import Uppy from '@uppy/core'
import Dashboard from '@uppy/dashboard'
import XHRUpload from '@uppy/xhr-upload'

import '@uppy/core/dist/style.css'
import '@uppy/dashboard/dist/style.css'
//use autoplay plugin


window.initUppyGalleryUploader = function () {
    const uppy = new Uppy({
        restrictions: {
            maxNumberOfFiles: 10,
            allowedFileTypes: ['image/*']
        },
        autoProceed: false
    });

    uppy.use(Dashboard, {
        inline: true,
        target: '#uppyUploader',
        metaFields: [
            { id: 'caption',  name: 'Caption', placeholder: 'Enter caption...' },

        ]
    });

    uppy.use(XHRUpload, {
        endpoint: 'admin/website/galleries/upload',
        fieldName: 'image',
        bundle: false,
        formData: true,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'X-Requested-With': 'XMLHttpRequest', // 👈 Required for Laravel to detect AJAX
        'Accept': 'application/json'           // 👈 Ensures Laravel returns JSON responses
        }

    });

};

