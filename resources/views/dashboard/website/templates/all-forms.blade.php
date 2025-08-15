  <div class="bg-white">
      <div class=" mx-auto p-4">
          <div class="flex justify-between items-center mb-4">
              <h1 class="text-2xl font-semibold">Applications</h1>
          </div>

          <div class="overflow-x-auto bg-white rounded shadow">
              <table class="min-w-full divide-y divide-gray-200">
                  <thead class="bg-gray-100">
                      <tr>
                          <th class="px-4 py-2 text-left text-base font-semibold text-gray-600">#</th>
                          <th class="px-4 py-2 text-left text-base font-semibold text-gray-600">Photo</th>
                          <th class="px-4 py-2 text-left text-base font-semibold text-gray-600">Name</th>
                          <th class="px-4 py-2 text-left text-base font-semibold text-gray-600">Gender</th>
                          <th class="px-4 py-2 text-left text-base font-semibold text-gray-600">Program</th>
                          <th class="px-4 py-2 text-left text-base font-semibold text-gray-600">Email</th>
                          <th class="px-4 py-2 text-left text-base font-semibold text-gray-600">Phone</th>
                          <th class="px-4 py-2 text-base font-semibold text-gray-600">Actions</th>
                      </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-100">
                      @forelse($applications as $index => $app)
                          <tr class="hover:bg-gray-50">
                              <td class="px-4 py-2 text-base text-gray-800">{{ $index + 1 }}</td>
                              <td class="py-2 px-4 !w-[10%]">
                                  <img width="100" class="ui image   mini  " src="{{ $app->passport_photo }}">
                              </td>
                              <td class="px-4 py-2 text-base text-gray-800">
                                  {{ $app->surname }} {{ $app->given_name }}
                              </td>

                              <td class="px-4 py-2 text-base text-gray-800">{{ $app->gender }}</td>
                              <td class="px-4 py-2 text-base text-gray-800">{{ $app->study_program }}</td>
                              <td class="px-4 py-2 text-base text-gray-800">{{ $app->email ?? '-' }}</td>
                              <td class="px-4 py-2 text-base text-gray-800">{{ $app->phone }}</td>
                              <td class="px-4 py-2 text-base text-gray-800 flex space-x-2">
                                  <button x-data="{
                                      viewForm(button) {
                                          axios.post('admin/website/applications/view?id=' + button.dataset.id)
                                              .then((res) => {
                                                  //remove class loading from the button
                                                  $('#content').html(res.data.view)
                                              }).catch(() => {})
                                      },
                                  }" data-id="{{ $app->id }}"
                                      @click.prevent="viewForm($event.target)"
                                      class="!bg-green-500 ui button green mini hover:bg-green-600 text-white px-3 py-1 rounded text-xs">
                                      View
                                  </button>


                                  <button x-data="{
                                      deleting: false,
                                      deleteEvent(button) {
                                          if (confirm('Are you sure you want to delete this event?')) {
                                              //add class loading to the button
                                              button = button || event.target;
                                              if (!button.classList.contains('loading')) {
                                                  button.classList.add('loading');
                                              }
                                              //add class loading to the button
                                              if (!button.classList.contains('loading')) {
                                                  button.classList.add('loading');
                                              }

                                              axios.post('admin/website/applications/delete', {
                                                      id: button.dataset.id
                                                  })
                                                  .then((res) => {
                                                      //remove class loading from the button
                                                      button.classList.remove('loading');
                                                      document.querySelectorAll('.all-appForms').forEach(button => {
                                                          button.click();
                                                      });


                                                  }).catch(() => {})
                                          }
                                      }
                                  }" data-id="{{ $app->id }}"
                                      @click.prevent="deleteEvent($event.target)"
                                      class="bg-red-500 ui button red mini hover:bg-red-600 text-white px-3 py-1 rounded text-xs">
                                      Delete
                                  </button>


                                  <button x-data="{
                                      sending: false,
                                      sendMail(button) {
                                          this.sending = true

                                          axios.post('admin/website/applications/send-mail', {
                                                  id: {{ $app->id }}
                                              })
                                              .then((res) => {
                                                  //remove class loading from the button
                                                  console.log(res.data.message)
                                                  this.sending = false

                                              }).catch(() => {
                                                  this.sending = false
                                              })
                                      }

                                  }"
                                      @click="sendMail($event.target)"
                                      class="bg-indigo-500 ui button transition blue mini hover:bg-indigo-600 text-white px-3 py-1 rounded text-xs"
                                      :class="{ 'opacity-50 pointer-events-none': sending }">
                                      <span  x-show="!sending">Send Mail</span>
                                      <span x-show="sending" class="inline-block animate-pulse">Sending...</span>
                                  </button>
                              </td>
                          </tr>
                      @empty
                          <tr>
                              <td colspan="7" class="px-4 py-4 text-center text-gray-500 text-base">
                                  No applications found.
                              </td>
                          </tr>
                      @endforelse
                  </tbody>
              </table>
          </div>

          <div class="mt-4">
              {{ $applications->links() }}
          </div>
      </div>
  </div>
