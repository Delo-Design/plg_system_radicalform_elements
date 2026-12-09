// YOOtheme keeps a live copy of the layout in the customizer. Set the key on
// that copy so preview, save and a second save in the same session agree.
document.addEventListener('DOMContentLoaded', () => {
    window.yootheme?.hooks?.before('app.init', ({Vue}) => {
        const builders = new WeakMap();
        const fieldTypes = new Set([
            'rfinput', 'rfhiddeninput', 'rfformtextarea', 'rfformupload',
            'rfformselect', 'rfformradio', 'rfformcheckboxes',
        ]);
        const booleanAttributes = new Set([
            'allowfullscreen', 'async', 'autofocus', 'autoplay', 'checked', 'controls', 'default',
            'defer', 'disabled', 'formnovalidate', 'hidden', 'inert', 'ismap', 'itemscope', 'loop',
            'multiple', 'muted', 'nomodule', 'novalidate', 'open', 'playsinline', 'readonly',
            'required', 'reversed', 'selected',
        ]);
        let entityDecoder;

        function trimAttribute(value) {
            return value.replace(/^[\x00\t\n\v\r ]+|[\x00\t\n\v\r ]+$/g, '');
        }

        function decodeEntities(value) {
            return value.replace(/&(?:#([0-9]+)|#x([0-9a-f]+)|[a-z][a-z0-9]+);/gi, (entity, decimal, hex) => {
                if (decimal !== undefined || hex !== undefined) {
                    const code = decimal === undefined ? Number.parseInt(hex, 16) : Number(decimal);
                    // Match PHP's ENT_HTML5 rules for numeric references.
                    if ((code < 32 && ![9, 10, 12].includes(code)) || (code >= 127 && code <= 159)
                        || (code >= 0xd800 && code <= 0xdfff) || (code >= 0xfdd0 && code <= 0xfdef)
                        || code > 0x10ffff || (code & 0xffff) >= 0xfffe) {
                        return entity;
                    }
                    return String.fromCodePoint(code);
                }

                entityDecoder ??= document.createElement('template');
                // In attribute context an unknown entity cannot match a shorter prefix.
                entityDecoder.innerHTML = '<span data-value="' + entity + '"></span>';
                return entityDecoder.content.firstElementChild.getAttribute('data-value');
            });
        }

        function nameAttribute(line, legacy) {
            if (legacy) {
                // Keep this grammar aligned with FieldHelper::parseAttributes().
                const attributes = [...line.matchAll(/([A-Za-z_:][-A-Za-z0-9_:.]*)(?:[ \t]*=[ \t]*(?:"([^"]*)"|'([^']*)'|([^ \t"'\x60<>]+)))?(?=[ \t]|$)[ \t]*/gy)];
                const last = attributes.at(-1);
                if (attributes.length > 1 && last.index + last[0].length === line.length) {
                    let unquoted = false;
                    let name;
                    let valid = true;
                    for (const [, attribute, doubleQuoted, singleQuoted, bareValue] of attributes) {
                        const key = attribute.toLowerCase();
                        const value = doubleQuoted ?? singleQuoted ?? bareValue;
                        if (value !== undefined) {
                            unquoted = bareValue !== undefined;
                        } else if (unquoted && !key.startsWith('data-') && !booleanAttributes.has(key)) {
                            valid = false;
                            break;
                        }
                        if (key === 'name' && name === undefined) {
                            name = value ?? '';
                        }
                    }
                    if (valid) {
                        return name;
                    }
                }
            }

            const equals = line.indexOf('=');
            const key = equals === -1 ? line : trimAttribute(line.slice(0, equals));
            if (key.toLowerCase() === 'name') {
                const value = equals === -1 ? '' : trimAttribute(line.slice(equals + 1));
                return value.replace(/^(["'])(.*)\1$/s, '$2');
            }
        }

        function explicitName({type, props = {}}) {
            const manual = type === 'rfhiddeninput' ? props.inputname : props.field_name;
            // These controls allow a name override in their free-form attributes.
            const attributes = ['rfinput', 'rfformselect'].includes(type) ? props.attrs : '';
            const legacy = type === 'rfformselect';
            let override;
            for (const line of (attributes || '').split(/\r\n|[\n\r\v\f\u0085\u2028\u2029]/u)) {
                const value = nameAttribute(trimAttribute(line), legacy);
                if (value !== undefined) {
                    override = value;
                    if (legacy) {
                        break;
                    }
                }
            }
            if (override !== undefined) {
                const name = decodeEntities(override);
                return trimAttribute(name) ? name : '';
            }
            if (typeof manual === 'string' || typeof manual === 'number') {
                const name = decodeEntities(String(manual));
                return trimAttribute(name) ? name : null;
            }
            return null;
        }

        function classNames(node) {
            const classes = node.props?.class;
            return typeof classes === 'string' ? classes.split(/\s+/) : [];
        }

        function hasControlMissingClasses(node, sectionHasSteps, hasForm = false) {
            const insideForm = hasForm || classNames(node).includes('rf-form');
            if (insideForm && sectionHasSteps) {
                return false;
            }

            return (node.children || []).some(child => {
                if (child.type === 'section') {
                    return false;
                }

                // RF Previous uses the type rfpevious in saved layouts.
                if (child.type === 'rfnext' || child.type === 'rfpevious') {
                    return !insideForm || !sectionHasSteps;
                }

                return (!insideForm && (fieldTypes.has(child.type) || child.type === 'rfsubmit'))
                    || hasControlMissingClasses(child, sectionHasSteps, insideForm);
            });
        }

        function collectFields(node, path, form, forms) {
            if (classNames(node).includes('rf-form')) {
                form = node;
            }
            if (fieldTypes.has(node.type)) {
                if (!forms.has(form)) {
                    forms.set(form, []);
                }
                forms.get(form).push({node, path, manual: explicitName(node)});
                return;
            }
            (node.children || []).forEach((child, index) => {
                collectFields(child, path === '' ? String(index) : path + '-' + index, form, forms);
            });
        }

        function uniqueName(base, reserved) {
            let name = base;
            for (let suffix = 2; reserved.has(name); suffix++) {
                name = base + '_' + suffix;
            }
            return name;
        }

        function legacyName(node, prefix, path) {
            const oldId = node.id ?? node.attrs?.['data-id'];
            const id = (typeof oldId === 'string' || typeof oldId === 'number') && String(oldId) !== ''
                ? String(oldId) : (prefix || 'page#') + (path || 'root');
            return 'name' + id.replace(/#|-|page/g, '');
        }

        function randomName() {
            const bytes = crypto.getRandomValues(new Uint8Array(16));
            return 'rf_' + Array.from(bytes, byte => byte.toString(16).padStart(2, '0')).join('');
        }

        function reconcileFields(fields, state, loading, prefix) {
            const reserved = new Set(fields.filter(field => field.manual)
                .map(field => field.manual.split('[', 1)[0]));
            const savedNames = new Set();
            const conflicts = [];
            const pending = [];
            for (const field of fields) {
                const {node, manual} = field;
                const key = node.props?.rf_auto_name;
                const saved = typeof key === 'string' && key.trim() ? key : '';
                const existing = state.known.has(node);
                state.known.add(node);
                if (manual !== null && !saved) {
                    continue;
                }
                // Typing a manual name in another field must never rewrite a saved key.
                // Reserve existing objects before assigning keys to copies, even if pasted first.
                if ((loading || existing) && saved && !savedNames.has(saved)) {
                    savedNames.add(saved);
                    reserved.add(saved);
                } else if (loading && saved) {
                    conflicts.push({...field, base: saved});
                } else {
                    pending.push(field);
                }
            }
            for (const {node, path, base: savedBase} of conflicts.concat(pending)) {
                const base = savedBase || (loading ? legacyName(node, prefix, path) : randomName());
                const name = uniqueName(base, reserved);
                reserved.add(name);
                // The builder sometimes decodes an empty PHP props array as [].
                if (!node.props || Array.isArray(node.props)) {
                    Vue.set(node, 'props', {...node.props});
                }
                Vue.set(node.props, 'rf_auto_name', name);
            }
        }

        function reconcile(builder, state, loading) {
            if (state.updating || !builder.node) {
                return;
            }
            state.updating = true;
            try {
                const forms = new Map();
                collectFields(builder.node, '', builder.node, forms);
                for (const fields of forms.values()) {
                    reconcileFields(fields, state, loading, builder.prefix);
                }
            } finally {
                state.updating = false;
            }
        }

        function reset(builder) {
            let state = builders.get(builder);
            if (!state) {
                state = {known: new WeakSet(), updating: false};
                builders.set(builder, state);
            }
            state.root = builder.node;
            reconcile(builder, state, true);
            return state;
        }

        Vue.events.on('statusesNode', ({result = []}, node) => {
            if (node.type !== 'section') {
                return;
            }

            const sectionHasSteps = classNames(node).includes('rf-steps');
            if (hasControlMissingClasses(node, sectionHasSteps)) {
                return [...result, 'rfe-missing-classes'];
            }
        });

        // resetNode runs on loading an article/template and on Cancel, before the
        // builder clones the baseline layout it uses for its unsaved-change check.
        Vue.events.on('resetNode', (_event, _node, builder) => {
            reset(builder);
        });
        Vue.events.on('initBuilder', ({origin: builder}) => {
            const state = reset(builder);
            builder.$subscribe(() => {
                if (state.root === builder.node) {
                    reconcile(builder, state, false);
                    return;
                }
                // A root replacement may be a load/reset or a library insertion.
                // resetNode identifies the former synchronously after assignment.
                const root = builder.node;
                queueMicrotask(() => {
                    if (builder.node === root && state.root !== root) {
                        state.root = root;
                        reconcile(builder, state, false);
                    }
                });
            }, {flush: 'sync'});
        });
    });
}, {capture: true, once: true});
