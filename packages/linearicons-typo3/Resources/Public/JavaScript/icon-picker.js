
import { Plugin } from '@ckeditor/ckeditor5-core';
import { createDropdown, addToolbarToDropdown, ButtonView } from '@ckeditor/ckeditor5-ui';
import { toWidget } from '@ckeditor/ckeditor5-widget';

export class IconPicker extends Plugin {
    static pluginName = 'IconPicker';

    init() {
        const editor = this.editor;
        // { factory: '/_assets/.../factory.svg', ... } из PHP-listener
        const icons = editor.config.get('sanIcons') || {};


        console.log(Object.keys(icons).length)

        // --- DOM ---
        editor.model.schema.register('sanIcon', {
            inheritAllFrom: '$inlineObject',
            allowAttributes: ['iconName'],
        });

        // --- HTML -> DOM ---
        editor.conversion.for('upcast').elementToElement({
            view: { name: 'i', classes: 'san-icon' },
            model: (viewEl, { writer }) => {
                const classes = [...viewEl.getClassNames()];
                let name = '';
                const modern = classes.find(c => c.startsWith('san-icon--'));
                const legacy = classes.find(c => c.startsWith('linearicons-'));
                if (modern) name = modern.replace('san-icon--', '');
                else if (legacy) name = legacy.replace('linearicons-', '');
                return writer.createElement('sanIcon', { iconName: name });
            },
            converterPriority: 'high',
        });

        // --- Dom -> HTML (in db ) ---
        editor.conversion.for('dataDowncast').elementToElement({
            model: 'sanIcon',
            view: (m, { writer }) => writer.createContainerElement('i', {
                class: 'san-icon san-icon--' + m.getAttribute('iconName'),
            }),
        });

        // --- DOM -> view in RTE (SVG-image) ---
        editor.conversion.for('editingDowncast').elementToElement({
            model: 'sanIcon',
            view: (m, { writer }) => {
                const url = icons[m.getAttribute('iconName')] || '';
                const span = writer.createContainerElement('i', { class: 'san-icon' });
                const raw = writer.createRawElement('i', {}, (dom) => {
                    dom.innerHTML =
                        `<img src="${url}" alt="" style="width:1.2em;height:1.2em;vertical-align:-0.2em">`;
                });
                writer.insert(writer.createPositionAt(span, 0), raw);
                return toWidget(span, writer);
            },
        });

        // --- btn-dropdown ---
       /* editor.ui.componentFactory.add('iconPicker', (locale) => {
            const dropdown = createDropdown(locale);
            dropdown.buttonView.set({ label: 'Icon', withText: true, tooltip: true });

            const buttons = Object.entries(icons).map(([name, url]) => {
                const btn = new ButtonView(locale);
                btn.set({ label: name, tooltip: true, withText: false });

                btn.extendTemplate({
                    attributes: {
                        style: `width:36px;height:36px;background:url("${url}") center / 22px 22px no-repeat;`,
                    },
                });

                btn.on('execute', () => {
                    editor.model.change(writer => {
                        editor.model.insertObject(
                            writer.createElement('sanIcon', { iconName: name })
                        );
                    });
                    editor.editing.view.focus();
                    dropdown.isOpen = false;
                });
                return btn;
            });

            addToolbarToDropdown(dropdown, buttons);

            dropdown.on('change:isOpen', (evt, prop, isOpen) => {
                if (!isOpen) return;
                const items = dropdown.toolbarView?.element?.querySelector('.ck-toolbar__items');
                if (items) {
                    items.style.display = 'grid';
                    items.style.gridTemplateColumns = 'repeat(10, 40px)';
                    items.style.gap = '4px';
                    items.style.overfow = 'scroll';
                    items.style.maxHeight = '200px';
                    items.style.overflowX = 'hidden';
                    items.style.padding = '4px'
                    items.style.overflowY = 'scroll';
                    items.style.scrollbarWidth = 'thin';
                    items.style.scrollbarColor = 'rgba(0,0,0,0.2) transparent';
                    items.style.msOverflowStyle = 'none';
                    items.style.msOverflowStyle = '-ms-autohiding-scrollbar';
                    items.onscroll = () => {
                        items.style.scrollbarWidth = 'none';
                        items.style.msOverflowStyle = 'none';
                    };
                }
            });

            return dropdown;
        }); */

        editor.ui.componentFactory.add('iconPicker', (locale) => {
            const dropdown = createDropdown(locale);
            dropdown.buttonView.set({ label: 'Linearicons', withText: true, tooltip: true });


            const buttons = Object.entries(icons).map(([name, url]) => {
                const btn = new ButtonView(locale);
                btn.set({ label: name, tooltip: true, withText: false });

                btn.extendTemplate({
                    attributes: {
                        style: `width:36px;height:36px;background:url("${url}") center / 22px 22px no-repeat;`,
                        'data-icon-name': name, // für die Suche später
                    },
                });

                btn.on('execute', () => {
                    editor.model.change(writer => {
                        editor.model.insertObject(
                            writer.createElement('sanIcon', { iconName: name })
                        );
                    });
                    editor.editing.view.focus();
                    dropdown.isOpen = false;
                });
                return btn;
            });

            addToolbarToDropdown(dropdown, buttons);

            dropdown.on('change:isOpen', (evt, prop, isOpen) => {
                if (!isOpen) return;

                const panel = dropdown.panelView.element;
                const items = panel?.querySelector('.ck-toolbar__items');
                if (!items) return;

                items.style.display = 'grid';
                items.style.gridTemplateColumns = 'repeat(10, 40px)';
                items.style.gap = '4px';
                items.style.maxHeight = '200px';
                items.style.overflowX = 'hidden';
                items.style.overflowY = 'scroll';
                items.style.padding = '4px';
                items.style.scrollbarWidth = 'thin';
                items.style.scrollbarColor = 'rgba(0,0,0,0.2) transparent';

                if (!panel.querySelector('.san-icon-search')) {
                    const search = document.createElement('input');
                    search.type = 'text';
                    search.placeholder = 'Search...';
                    search.className = 'san-icon-search';
                    search.style.cssText =
                        'display:block;width:100%;box-sizing:border-box;padding:6px 8px;' +
                        'margin-bottom:4px; margin-top: .5rem; border:1px solid #ccc;border-radius:4px;font-size:13px;';

                    search.addEventListener('input', () => {
                        const q = search.value.trim().toLowerCase();
                        items.querySelectorAll('[data-icon-name]').forEach((el) => {
                            const name = el.getAttribute('data-icon-name');
                            el.style.display = name.includes(q) ? '' : 'none';
                        });
                    });
                    search.addEventListener('keydown', (e) => e.stopPropagation());
                    search.addEventListener('click', (e) => e.stopPropagation());

                    items.parentNode.insertBefore(search, items);

                    setTimeout(() => search.focus(), 0);
                } else {
                    const search = panel.querySelector('.san-icon-search');
                    search.value = '';
                    items.querySelectorAll('[data-icon-name]').forEach((el) => { el.style.display = ''; });
                    setTimeout(() => search.focus(), 0);
                }
            });

            return dropdown;
        });


    }
}