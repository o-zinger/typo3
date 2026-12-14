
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


    }
}