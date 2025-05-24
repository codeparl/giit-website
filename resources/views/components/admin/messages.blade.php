<div x-cloak
    :class="{ 'translate-x-[0] visible': notification.show, 'translate-x-[150%] invisible': !notification.show }"
    class="notification-mesages overflow-hidden  transition-all duration-500 ease-in-out flex justify-end  fixed  bg-black/50 z-[30] top-0 left-0 right-0 bottom-0">
    <div
        class="h-full relative auto mr-0 rtl:mr-auto rtl:ml-0 max-w-md right-0 top-0  overflow-y-auto bg-white w-[320px]">
        <button @click.prevent.stop="showNotification"
            class="ui absolute small showNotification !w-[35px] top-0.5 right-0.5 button basic icon"> <i
                class="fas fa-times fa-sm  "></i>
        </button>

        <div class="flex  w-full   flex-col justify-center items-center">

            <div class="ui  accordion !w-full  !mt-8">

                <div class="content active p-2">
                    <template v-if="notification.data.length == 0 && notification.loading == false">
                        <div class="mt-[70px] text-lg  text-center  flex  items-center flex-col w-full relative  justify-center">

                    <svg class=" w-7 h-7 block" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                                </path>
                            </svg>
                            <span class="block text-lg font-extrabold text-badge1">No notifications here</span>
                            <span class="block text-base">Please check again later</span>
                        </div>
                    </template>

                    <template v-if="notification.loading">
                        <div class="  ui segment !w-full h-[300px] !border-0 relative !shadow-none">
                            <div class="ui active inverted dimmer  !mt-16 !max-h-[300px] !max-w-[100%] ">
                                <div class="ui large text loader ">
                                    Loading notifications,<br> please wait...
                                </div>
                            </div>

                        </div>
                    </template>

                    <template v-if="notification.data.length > 0 && notification.loading == false">
                        <div class="ui  accordion !w-full styled">
                            <template v-for="note  in notification.data">
                                <div class="title ">
                                    <i class="dropdown icon"></i>
                                    @{{ note.data.title }}

                                    <a :class="{
                                        'red':note.data.level == 0,
                                        'orange':note.data.level == 1,
                                        'green':note.data.level == 2,
                                        'blue':note.data.level == 3
                                    }"
                                    class="ui  empty circular label float-right"></a>
                                </div>
                                <div class="content !px-2" v-html="note.data.message"> </div>

                            </template>
                        </div>

                    </template>
                </div>
            </div>
        </div>

    </div>
</div>
