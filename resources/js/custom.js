// function browseImage(inputSelector, thumbnail) {
//     $(inputSelector).click();
//     $(inputSelector).on("change", function() {
//         var input = $(this)[0];
//         var types = /image\/[jpg|png|gif]/;
//         if (input.files[0] && input.files[0].type.match(types)) {
//             var reader = new FileReader();
//             reader.onload = function(e) {
//                 $(thumbnail).attr("src", e.target.result);
//             };
//             reader.readAsDataURL(input.files[0]);
//         }
//     })
// }

//use an IIFE function to handle image browse and preview,
// do not use browseImage function and jquery selector in the HTML
//use single quote for strings
//when the image is click trigger input click event
// (() => {
//     const imageInput = document.getElementById('image-input');
//     const imageThumbnail = document.getElementById('image-thumbnail');

//     imageThumbnail.addEventListener('click', function() {
//         imageInput.click();
//     });

//     imageInput.addEventListener('change', function() {
//         const input = this;
//         const types = /image\/[jpg|png|gif]/;
//         if (input.files[0] && input.files[0].type.match(types)) {
//             const reader = new FileReader();
//             reader.onload = function(e) {
//                 imageThumbnail.src = e.target.result;
//             };
//             reader.readAsDataURL(input.files[0]);
//         }
//     });
// })();
