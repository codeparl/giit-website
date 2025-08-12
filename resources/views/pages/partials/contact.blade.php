<section class="w-full bg-cover  bg-no-repeat bg-top py-10 my-0 relative  " style="background-image: url({{ asset('images/map.jpg') }})">
{{-- Overlay Background --}}
    <div class="absolute inset-0 bg-white opacity-85 z-0"></div>

<div class="w-full lg:w-[75%] relative z-[1]  mx-auto px-2 md:px-6 py-12 bg-transparent  mt-10 grid grid-cols-1 md:grid-cols-2 gap-16 items-start"
    x-data="contactForm()">

    {{-- Teaser Section --}}
    <div id="teaser-section" class="md:opacity-0 translate-y-10 transition-all duration-700">
        <h2 class="text-4xl heading font-notobold font-bold  mb-4">Get in Touch</h2>
        <p class="text-gray-600 text-base mb-6">
            Interested in joining GI-IT or have questions about our programs? Whether you're looking to enroll, request information, or need guidance, we’re here to help. Fill in the form and our admissions team will get back to you shortly.
        </p>
        <ul class="text-gray-700 space-y-2">
            <li><strong>Phone:</strong> +256 700 000000</li>
            <li><strong>Email:</strong> info@giit.ac.ug</li>
            <li><strong>Location:</strong> Kampala, Uganda</li>
        </ul>
        <div class="md:shadow-lg bg-white border  rounded-lg w-full relative mt-4 p-4 ">
            <iframe class="bg-cover" style="background-image: url({{ asset('images/giit-map.png') }})"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.748087744!2d32.56907127496448!3d0.3399625496567031!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x177dbb9e30a8d9cf%3A0xa51b33c849418da1!2sHaruna%20towers%20kubiri%20makerere%20opposite%20hass%20petrol%20station!5e0!3m2!1sen!2sug!4v1748112436076!5m2!1sen!2sug"
                width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>

    {{-- Contact Form --}}
    <div id="contact-form" class="  md:opacity-0 translate-y-10 transition-all duration-700">
        <x-contact-form />
    </div>
</div>
</section>

<script>
    function contactForm() {
        return {
            form: {
                name: '',
                email: '',
                subject: '',
                message: ''
            },
            errors: {},
            loading: false,
            successMessage: '',

            async submitForm() {
                this.loading = true;
                this.errors = {};
                this.successMessage = '';

                try {
                    const response = await axios.post('{{ route('contact.submit') }}', this.form);
                    this.successMessage = response.data.message;
                    this.form = {
                        name: '',
                        email: '',
                        subject: '',
                        message: ''
                    };
                } catch (error) {
                    if (error.response.status === 422) {
                        this.errors = error.response.data.errors;
                    } else {
                        this.successMessage = 'An unexpected error occurred. Please try again.';
                    }
                }

                this.loading = false;
            }
        }
    }
</script>

<script>
   document.addEventListener('DOMContentLoaded', () => {
    // Create a media query condition
    const mm = gsap.matchMedia();

    mm.add("(min-width: 768px)", () => {
        gsap.registerPlugin(ScrollTrigger);

        gsap.fromTo("#teaser-section",
            { opacity: 0, y: 40 },
            {
                opacity: 1,
                y: 0,
                duration: 1.2,
                ease: "power2.out",
                scrollTrigger: {
                    trigger: "#teaser-section",
                    start: "top 85%",
                    toggleActions: "play none none none"
                }
            }
        );

        gsap.fromTo("#contact-form",
            { opacity: 0, y: 40 },
            {
                opacity: 1,
                y: 0,
                duration: 1.2,
                ease: "power2.out",
                scrollTrigger: {
                    trigger: "#contact-form",
                    start: "top 85%",
                    toggleActions: "play none none none"
                }
            }
        );

        // Return cleanup function
        return () => {
            // Optional: kill animations when media query no longer matches
        };
    });
});
</script>
