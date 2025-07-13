@props(['name','required'=>false])

<label class="my-5 border-2 border-dashed transition-all duration-500 p-5  border-gray-400">
    <span class="block  text-slate-600 my-2 text-2xl">Click to add a photo</span>
   <input id="{{ $name }}"  @required($required) x-ref="{{ $name }}" class="hidden" type="file" >

   <img @click="() => {
    const imageInput = document.getElementById('{{ $name }}');
    const imageThumbnail = document.getElementById('{{ $name }}'+'-thumbnail');
    imageThumbnail.addEventListener('click', function() {
        imageInput.click();
    });
    imageInput.addEventListener('change', function() {
        const input = this;
        const types = /image\/[jpg|png|gif]/;
        if (input.files[0] && input.files[0].type.match(types)) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imageThumbnail.src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    });
}" id="{{ $name }}-thumbnail" width="200"
        class="hover-zoom hover:opacity-[0.5] transition-all duration-500 cursor-pointer block"
        data-holder="{{asset('images/phd/image.jpg')}}" src="{{asset('images/phd/image.jpg')}}"
        alt="photo placeholder">

</label>

