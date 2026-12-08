<?php defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Log\Log;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

class plgSystemRadicalform_elementsInstallerScript
{
    private const LEGACY_UPDATE_SITE_URLS = [
        'https://hika.su/update/free/plg_radicalform_elements.xml',
        'https://hika.su/update/free/plg_system_radicalform_elements.xml',
    ];

    private bool $repairingInstallation = false;

    /**
     * Runs right after any installation action.
     *
     * @param   string            $type    Type of PostFlight action. Possible values are:
     * @param   InstallerAdapter  $parent  Parent object calling object.
     *
     * @since  1.1.0
     */

    protected $minimumPHPVersion = '8.2.0';
    protected $minimumJoomlaVersion = '5.0.0';
    protected $minimumYOOthemeVersion = '5.0.53';

    function postflight($type, $parent)
    {
        // Enable plugin
        if ($type === 'install')
        {
            $this->enablePlugin($parent);
        }

        if ($type === 'update' || ($type === 'install' && $this->repairingInstallation))
        {
            try
            {
                $this->migrateUpdateSites($parent);
            }
            catch (Throwable)
            {
                // Skip Joomla's update site registration for this install. It can reuse a legacy row.
                $manifest = $parent->getParent()->getManifest();
                unset($manifest->updateservers);

                Factory::getApplication()->enqueueMessage(
                    Text::_('PLG_RFE_FORM_INSTALL_UPDATE_SITE_MIGRATION_FAILED'),
                    'warning'
                );
            }
        }
    }

    public function preflight($type, $parent)
    {
        if ($type === 'uninstall')
        {
            return true;
        }

        // Load translations from the directory containing the package manifest.
        $parent->loadLanguage($parent->getParent()->getPath('source'));

        // Check the minimum PHP version
        if (!version_compare(PHP_VERSION, $this->minimumPHPVersion, 'ge'))
        {
            $msg = '<p>' . Text::sprintf('PLG_RFE_FORM_INSTALL_MIN_PHP', $this->minimumPHPVersion) . '</p>';
            Log::add($msg, Log::WARNING, 'jerror');

            return false;
        }

        // Check the minimum Joomla! version
        if (!version_compare(JVERSION, $this->minimumJoomlaVersion, 'ge'))
        {
            $msg = '<p>' . Text::sprintf('PLG_RFE_FORM_INSTALL_MIN_JOOMLA', $this->minimumJoomlaVersion) . '</p>';
            Log::add($msg, Log::WARNING, 'jerror');

            return false;
        }

        // Check the minimum YOOtheme Pro version
        $manifestPath = JPATH_SITE . '/templates/yootheme/templateDetails.xml';
        $yoothemeManifest = is_file($manifestPath)
            ? simplexml_load_file($manifestPath, SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING)
            : false;
        if ($yoothemeManifest === false || version_compare(trim((string) $yoothemeManifest->version), $this->minimumYOOthemeVersion, 'lt'))
        {
            $msg = '<p>' . Text::sprintf('PLG_RFE_FORM_INSTALL_MIN_YOOTHEME', $this->minimumYOOthemeVersion) . '</p>';
            Log::add($msg, Log::WARNING, 'jerror');

            return false;
        }

        if ($type === 'install')
        {
            // Joomla can use the install route when the plugin row exists but its directory is missing.
            $db = Factory::getContainer()->get(DatabaseInterface::class);
            $this->repairingInstallation = $this->findExtensionId($db, $parent) !== 0;
        }

        return true;
    }

    /**
     * Enable plugin after installation.
     *
     * @param   InstallerAdapter  $parent  Parent object calling object.
     *
     * @since  1.1.0
     */
    protected function enablePlugin($parent)
    {
        // Prepare plugin object
        $plugin          = new stdClass();
        $plugin->type    = 'plugin';
        $plugin->element = $parent->getElement();
        $plugin->folder  = (string) $parent->getParent()->manifest->attributes()['group'];
        $plugin->enabled = 1;

        // Update record
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $db->updateObject('#__extensions', $plugin, array('type', 'element', 'folder'));
    }

    private function migrateUpdateSites(InstallerAdapter $parent): void
    {
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $manifest = $parent->getManifest();

        $db->transactionStart(true);

        try
        {
            // Serialize simultaneous migrations for this plugin.
            $extensionId = $this->findExtensionId($db, $parent, true);

            if (!$extensionId)
            {
                throw new RuntimeException('The plugin extension ID was not found.');
            }

            $legacySites = $this->findLegacyUpdateSites($db, $extensionId);
            $hasEnabledLegacySite = (bool) array_filter(array_column($legacySites, 'enabled_link'));

            // Joomla registers the manifest URL after postflight. Link it now so Joomla doesn't reuse an older site.
            $this->linkUpdateSite($db, $manifest->updateservers->server, $extensionId, $hasEnabledLegacySite);
            $this->removeLegacyUpdateSites($db, $extensionId, array_keys($legacySites));
            $db->transactionCommit(true);
        }
        catch (Throwable $exception)
        {
            $db->transactionRollback(true);

            throw $exception;
        }
    }

    private function findExtensionId(DatabaseInterface $db, InstallerAdapter $parent, bool $lock = false): int
    {
        $query = $db->createQuery()
            ->select($db->quoteName('extension_id'))
            ->from($db->quoteName('#__extensions'))
            ->where([
                $db->quoteName('type') . ' = ' . $db->quote('plugin'),
                $db->quoteName('element') . ' = ' . $db->quote($parent->getElement()),
                $db->quoteName('folder') . ' = ' . $db->quote((string) $parent->getManifest()['group']),
                $db->quoteName('client_id') . ' = 0',
            ]);

        return (int) $db->setQuery($lock ? $query . ' FOR UPDATE' : $query)->loadResult();
    }

    private function linkUpdateSite(DatabaseInterface $db, SimpleXMLElement $server, int $extensionId, bool $enableExisting): void
    {
        $location = trim((string) $server);
        $query = $db->createQuery()
            ->select($db->quoteName(['update_site_id', 'enabled']))
            ->from($db->quoteName('#__update_sites'))
            ->where($db->quoteName('location') . ' = :location')
            ->bind(':location', $location);
        $site = $db->setQuery($query)->loadObject();

        if (!$site)
        {
            $site = (object) [
                'name'     => (string) $server['name'],
                'type'     => (string) $server['type'],
                'location' => $location,
                'enabled'  => 1,
            ];
            $db->insertObject('#__update_sites', $site, 'update_site_id');
        }
        elseif ($enableExisting && (int) $site->enabled !== 1)
        {
            $site->enabled = 1;
            $site->last_check_timestamp = 0;
            $db->updateObject('#__update_sites', $site, 'update_site_id');
        }

        $siteId = (int) ($site->update_site_id ?? 0);

        if (!$siteId)
        {
            throw new RuntimeException('The SovMart update site ID was not found.');
        }

        $query = $db->createQuery()
            ->select($db->quoteName('update_site_id'))
            ->from($db->quoteName('#__update_sites_extensions'))
            ->where($db->quoteName('update_site_id') . ' = :siteId')
            ->where($db->quoteName('extension_id') . ' = :extensionId')
            ->bind(':siteId', $siteId, ParameterType::INTEGER)
            ->bind(':extensionId', $extensionId, ParameterType::INTEGER);

        if (!$db->setQuery($query)->loadResult())
        {
            $link = (object) ['update_site_id' => $siteId, 'extension_id' => $extensionId];
            $db->insertObject('#__update_sites_extensions', $link);
        }
    }

    private function findLegacyUpdateSites(DatabaseInterface $db, int $extensionId): array
    {
        $query = $db->createQuery()
            ->select($db->quoteName(['site.update_site_id', 'site.location']))
            ->select($db->quoteName('link.extension_id', 'enabled_link'))
            ->from($db->quoteName('#__update_sites', 'site'))
            ->leftJoin(
                $db->quoteName('#__update_sites_extensions', 'link'),
                $db->quoteName('link.update_site_id') . ' = ' . $db->quoteName('site.update_site_id')
                . ' AND ' . $db->quoteName('link.extension_id') . ' = :extensionId'
                . ' AND ' . $db->quoteName('site.enabled') . ' = 1'
            )
            ->whereIn($db->quoteName('site.location'), self::LEGACY_UPDATE_SITE_URLS, ParameterType::STRING)
            ->bind(':extensionId', $extensionId, ParameterType::INTEGER);

        // URL paths are case-sensitive even when the database collation isn't.
        return array_filter(
            $db->setQuery($query)->loadAssocList('update_site_id'),
            static fn(array $site): bool => in_array($site['location'], self::LEGACY_UPDATE_SITE_URLS, true)
        );
    }

    private function removeLegacyUpdateSites(DatabaseInterface $db, int $extensionId, array $siteIds): void
    {
        if (!$siteIds)
        {
            return;
        }

        $siteIdColumn = $db->quoteName('update_site_id');
        $extensionIdColumn = $db->quoteName('extension_id');
        $linksTable = $db->quoteName('#__update_sites_extensions');

        $query = $db->createQuery()
            ->delete($linksTable)
            ->whereIn($siteIdColumn, $siteIds)
            ->where($extensionIdColumn . ' = :extensionId')
            ->bind(':extensionId', $extensionId, ParameterType::INTEGER);
        $db->setQuery($query)->execute();

        $linkedSites = $db->createQuery()->select($siteIdColumn)->from($linksTable);
        $unlinkedSite = $siteIdColumn . ' NOT IN (' . $linkedSites . ')';

        $query = $db->createQuery()
            ->delete($db->quoteName('#__updates'))
            ->whereIn($siteIdColumn, $siteIds)
            ->where('(' . $extensionIdColumn . ' = :extensionId OR ' . $unlinkedSite . ')')
            ->bind(':extensionId', $extensionId, ParameterType::INTEGER);
        $db->setQuery($query)->execute();

        $query = $db->createQuery()
            ->delete($db->quoteName('#__update_sites'))
            ->whereIn($siteIdColumn, $siteIds)
            ->where($unlinkedSite);
        $db->setQuery($query)->execute();
    }
}
