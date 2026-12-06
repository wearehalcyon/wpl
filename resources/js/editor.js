import tinymce from 'tinymce/tinymce';

import 'tinymce/models/dom/model';
import 'tinymce/themes/silver/theme';
import 'tinymce/icons/default/icons';

import 'tinymce/plugins/autolink';
import 'tinymce/plugins/code';
import 'tinymce/plugins/fullscreen';
import 'tinymce/plugins/image';
import 'tinymce/plugins/link';
import 'tinymce/plugins/lists';
import 'tinymce/plugins/media';
import 'tinymce/plugins/preview';
import 'tinymce/plugins/table';
import 'tinymce/plugins/wordcount';

import 'tinymce/skins/ui/oxide/skin.min.css';
import contentUiCss from 'tinymce/skins/ui/oxide/content.min.css?raw';
import contentCss from 'tinymce/skins/content/default/content.min.css?raw';

window.initWpClassicEditor = function initWpClassicEditor(selector = '#wp-post-content') {
    const target = document.querySelector(selector);
    if (!target) {
        return;
    }

    tinymce.init({
        selector,
        license_key: 'gpl',
        height: 460,
        menubar: false,
        branding: false,
        promotion: false,
        skin: false,
        content_css: false,
        content_style: `${contentUiCss}\n${contentCss}\nbody { font-family: Georgia, "Times New Roman", serif; font-size: 16px; line-height: 1.7; padding: 12px 16px; color: #1d2327; }`,
        plugins: 'lists link image media table code fullscreen preview autolink wordcount',
        toolbar:
            'blocks | bold italic underline strikethrough | bullist numlist blockquote | alignleft aligncenter alignright | link image media table | removeformat code fullscreen',
        setup(editor) {
            editor.on('change keyup', () => {
                editor.save();
            });
            window.wpClassicEditor = editor;
        },
    });
};

document.addEventListener('DOMContentLoaded', () => {
    window.initWpClassicEditor();
});
