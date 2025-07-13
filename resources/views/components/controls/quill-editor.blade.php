@props(['data'])
@php
    $id  =  $data['name'];
@endphp
<div id="{{ $id }}-editor" class="min-h-[200px]">

</div>

<script>

    if(toolbarOptions ==  'undefined')
      var  toolbarOptions = []

      toolbarOptions = [
  ['bold', 'italic', 'underline', 'strike'],        // toggled buttons
  ['blockquote'],
  ['link', 'image','better-table'],
             // custom button values
  [{ 'list': 'ordered'}, { 'list': 'bullet' }, { 'list': 'check' }],
  [{ 'script': 'sub'}, { 'script': 'super' }],      // superscript/subscript
         // outdent/indent
  [{ 'direction': 'rtl' }],                         // text direction

  [{ 'size': ['small', false, 'large', 'huge'] }],  // custom dropdown
  [{ 'header': [1, 2, 3, 4, 5, 6, false] }],

  [{ 'color': [] }, { 'background': [] }],          // dropdown with defaults from theme
  [{ 'font': [] }],
  [{ 'align': [] }],

  ['clean']                                         // remove formatting button
];
if(quill ==  'undefined')
  var quill = null

      Quill.register({
  'modules/better-table': quillBetterTable
}, true)

   quill = new Quill('#{{ $id }}-editor', {
   modules: {
    toolbar: toolbarOptions,
     table: false,  // disable table module
      'better-table':{
         operationMenu: {
        items: {
          unmergeCells: {
            text: 'Another unmerge cells name'
          }
        }
      }
      }
  },
  placeholder: '{{ $data["placeholder"] }}',
  theme: 'snow', // or 'bubble'
  });

  // Add a custom Button to the Quill Editor's toolbar:
    // const myButton = new QuillToolbarButton({

    // icon: `<svg viewBox="0 0 18 18"> <path class="ql-stroke" d="M5,3V9a4.012,4.012,0,0,0,4,4H9a4.012,4.012,0,0,0,4-4V3"></path></svg>`
    // })

    // myButton.onClick = function(quill) {
    //     const { index, length } = quill.selection.savedRange
    //     const selectedText = quill.getText(index, length)
    //     const newText = selectedText.toUpperCase()
    //     quill.deleteText(index, length)
    //     quill.insertText(index, newText)
    //     quill.setSelection(index, newText.length)
    // }
    // myButton.attach(quill)
</script>
