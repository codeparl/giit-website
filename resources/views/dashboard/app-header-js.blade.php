<script>



const appheader = Vue.createApp({
            data() {
                return {
                    menuOn: false,
                    notification: {
                        show: false,
                        loading:false,
                        data:[]
                    }
                    
                }

            },
            watch: {
                'notification.show': function(val) {
                    if (this.notification.show)
                        $('body').addClass('overflow-hidden')
                    else
                        $('body').removeClass('overflow-hidden')
                },
                'notification.data': v =>{
                    
                   
                   
                }
            },
            mounted() {
                var vm = this;
                $('.ui.accordion').accordion()
                $(window).on('click', function(e) {
                    var target = $(e.target);
                    if (!target.is('#user-buttons , #user-menu'))
                        vm.menuOn = false;
                    if (target.is('div.notification-mesages')) {
                        vm.notification.show = false;
                    }
                });

                $('#showNotificationBtn').on('click', function(e){
                    e.stopPropagation();
                    e.preventDefault();
                    vm.notification.loading =  true

                    vm.notification.show = !vm.notification.show;
                    thisApp.silentRequest(true)
                    axios.get('ajax/portals/'+@js(adminPath('portal'))+'/notifications/system/all').then((res)=>{
                        thisApp.silentRequest(false)
                        vm.notification.data =    res.data
                        vm.notification.loading =  false
                       
                    }).catch(()=>{
                        thisApp.silentRequest(false)
                        vm.notification.loading =  false
                    })
                    

                })
            },
            methods: {
                showUserMenu() {
                    this.menuOn = !this.menuOn;
                },
                showNotification() {

                    this.notification.show = !this.notification.show;

                }

            },

        });

        appheader.mount('#appheader');

</script>