   <template x-if="successMessage">
            <div class="mb-4 p-4 text-green-800 bg-green-100 rounded-lg" x-text="successMessage"></div>
        </template>
<form @submit.prevent="submitForm" class="space-y-4 p-4 bg-white rounded-lg border shadow-xl">
            <h3 class="heading text-2xl p-2">Leave a message</h3>
            <div>
                <label class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" x-model="form.name"
                    class="w-full mt-1 rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="John Doe">
                <p class="text-xs text-red-600 mt-1" x-text="errors.name"></p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" x-model="form.email"
                    class="w-full mt-1 rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="john@example.com">
                <p class="text-xs text-red-600 mt-1" x-text="errors.email"></p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Subject</label>
                <input type="text" x-model="form.subject"
                    class="w-full mt-1 rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Message Subject">
                <p class="text-xs text-red-600 mt-1" x-text="errors.subject"></p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Message</label>
                <textarea x-model="form.message" rows="6"
                    class="w-full mt-1 rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Your message here..."></textarea>
                <p class="text-xs text-red-600 mt-1" x-text="errors.message"></p>
            </div>

            <div class="text-right">
                <button type="submit" :disabled="loading"
                    class="inline-flex items-center px-5 py-2.5 bg-giit text-white rounded-md font-medium shadow hover:bg-giit-600 focus:outline-none transition disabled:opacity-50 disabled:cursor-not-allowed">
                    <template x-if="loading">
                        <span>Sending...</span>
                    </template>
                    <template x-if="!loading">
                        <span>Send Message</span>
                    </template>
                </button>
            </div>
        </form>
        {{-- Alpine + Axios --}}
