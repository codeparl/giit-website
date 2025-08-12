<div class=" w-full bg-giit-orange/30  mx-auto relative pt-5 py-0">
    <div class="w-full lg:w-[75%] mx-auto   flex items-center justify-center flex-col ">


        <div class="w-full flex  justify-center items-center ">
           <div class="px-5">
            <h3 class="font-notoligter text-2xl uppercase">Newsletter</h3>
            <h2 class="heading font-notobold px-0 text-2xl md:text-5xl">Subscribe for updates</h2>
            <p class="text-lg font-notolight">
                Give us your email address to get weekly updates by subscribing to our newletter
            </p>
           </div>
           <div style="background-image: url({{ asset('images/giit.png') }})"
           class="py-[150px]  relative w-[35%] bg-cover bg-no-repeat

            "

           >

           </div>
        </div>




    </div>
  <div class="w-full bg-giit-orange p-5" x-data="subscriptionForm()">
    <form @submit.prevent="submitForm" class="flex w-full space-y-4 lg:space-y-0 flex-col md:flex-row items-center justify-end">
        <div class="text-2xl lg:text-3xl font-notomedium">
            Get the latest news!
        </div>
        <div class="w-full md:w-[65%]">
            <p class="w-full flex justify-center items-center">
                <input placeholder="Enter your email here..." type="email" x-model="email" class="w-[80%] md:w-[50%] focus:ring-0 border-0 bg-[#F0E0C4] block" :class="{'border-red-500': error}">
                <button type="submit" class="w-[100px] leading-[2.7] bg-gray-800 relative text-white" :disabled="loading">
                    <span x-show="!loading">Subscribe</span>
                    <span x-show="loading" class="flex items-center h-[35px] w-full justify-center">
                        <svg class="animate-spin h-5 w-5  text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </span>
                </button>
            </p>
            <div x-show="success" class="mt-2 text-green-800 font-medium text-center">
                Thank you! You've successfully subscribed to our newsletter.
            </div>
            <div x-show="error" class="mt-2 text-red-800 font-medium text-center" x-text="errorMessage"></div>
        </div>
    </form>
</div>

<script>
    function subscriptionForm() {
        return {
            email: '',
            success: false,
            error: false,
            errorMessage: '',
            loading: false,

            submitForm() {
                this.success = false;
                this.error = false;
                this.errorMessage = '';

                // Validate email
                if (!this.email) {
                    this.error = true;
                    this.errorMessage = 'Please enter your email address';
                    return;
                }

                if (!this.isValidEmail(this.email)) {
                    this.error = true;
                    this.errorMessage = 'Please enter a valid email address';
                    return;
                }

                this.loading = true;

                // Submit form using Axios
                axios.post('/subscribe', { email: this.email })
                    .then(response => {
                        this.loading = false;
                        this.success = true;
                        this.email = '';

                        // Hide success message after 5 seconds
                        setTimeout(() => {
                            this.success = false;
                        }, 5000);
                    })
                    .catch(error => {
                        this.loading = false;
                        this.error = true;
                        this.errorMessage = error.response?.data?.message || 'An error occurred. Please try again.';
                    });
            },

            isValidEmail(email) {
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return re.test(email);
            }
        }
    }
</script>
</div>

