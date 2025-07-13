import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
axios.defaults.headers.common['X-CSRF-TOKEN']
    = $("input[name='_token']").attr('value');
    axios.defaults.headers.common['X-CSRF-TOKEN']
    = $("meta[name='csrf-token']").attr('content');


axios.defaults.headers.post['responseType'] = 'json';
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

$.ajaxSetup({
    beforeSend: function (xhr) {
        xhr.setRequestHeader("X-CSRF-TOKEN", $("input[name='_token']").attr('value'));
    }
});
