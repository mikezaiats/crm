<script src="{{ asset_local('templates/pub/js/bootstrap-tour.js') }}"></script>
<script type="application/javascript"> 
    $(document).ready(function () {
        var tour = new Shepherd.Tour({
            defaultStepOptions: {
                classes: 'tour-container shadow-md bg-purple-dark',
                scrollTo: {
                    behavior: 'smooth',
                    block: 'center',
                }
            },
            exitOnEsc: true,
            useModalOverlay: true,
        });

        tour.addStep({
            arrow: false,
            text: '{{ __("content.take_tour_start") }}',
            attachTo: {
                element: '#take-a-tour',
                on: ''
            },
            buttons: [
                {
                    action: tour.cancel,
                    text: '{{ __("content.close") }}',
                    classes: 'btn btn-outline-white',
                }, {
                    text: '{{ __("content.start_tour") }}',
                    classes: 'btn btn-outline-white',
                    action: function() {
                        if($("#remaining-card").length == 0) {
                            $(".vertical-collapsed-menu").toggleClass("menu-open");
                        }
                        return tour.next();
                    }
                }
            ],
        });

        if($("#remaining-card").length != 0) {
            tour.addStep({
                title: '{{ __("content.remaining") }}',
                text: '{{ __("content.take_tour_start_remaining") }}',
                attachTo: {
                    element: '#remaining-card',
                    on: 'bottom'
                },
                buttons: [
                    {
                        action: tour.cancel,
                        text: '{{ __("content.close") }}',
                        classes: 'btn btn-outline-white',
                    },{

                        action: tour.back,
                        text: "{{ __('content.previous') }}",
                        classes: 'btn btn-outline-white',
                    },
                    {
                        text: '{{ __("content.next") }}',
                        classes: 'btn btn-outline-white',
                        action: function() {
                            $(".vertical-collapsed-menu").toggleClass("menu-open");
                            return tour.next();
                        }
                    }
                ],
            });
        }

        tour.addStep({
            title: '{{ __("content.dashboard") }}',
            text: '{{ __("content.take_tour_start_my_dashboard") }}',
            attachTo: {
                element: '#my-dashboard-nav',
                on: 'left'
            },
            buttons: [
                {
                    action: tour.cancel,
                    text: '{{ __("content.close") }}',
                    classes: 'btn btn-outline-white',
                },{

                    action: tour.back,
                    text: "{{ __('content.previous') }}",
                    classes: 'btn btn-outline-white',
                },
                {
                    action: tour.next,
                    text: '{{ __("content.next") }}',
                    classes: 'btn btn-outline-white',
                }
            ],
        });

        tour.addStep({
            title: '{{ __("content.profile_information") }}',
            text: '{{ __("content.take_tour_start_general") }}',
            attachTo: {
                element: '#my-profile-nav',
                on: 'left'
            },
            buttons: [
                {
                    action: tour.cancel,
                    text: '{{ __("content.close") }}',
                    classes: 'btn btn-outline-white',
                },{

                    action: tour.back,
                    text: "{{ __('content.previous') }}",
                    classes: 'btn btn-outline-white',
                },
                {
                    action: tour.next,
                    text: '{{ __("content.next") }}',
                    classes: 'btn btn-outline-white',
                }
            ],
        });

        tour.addStep({
            title: '{{ __("content.my_accounts") }}',
            text: '{{ __("content.take_tour_start_my_accounts") }}',
            attachTo: {
                element: '#my-accounts-nav',
                on: 'left'
            },
            buttons: [
                {
                    action: tour.cancel,
                    text: '{{ __("content.close") }}',
                    classes: 'btn btn-outline-white',
                },{

                    action: tour.back,
                    text: "{{ __('content.previous') }}",
                    classes: 'btn btn-outline-white',
                },
                {
                    action: tour.next,
                    text: '{{ __("content.next") }}',
                    classes: 'btn btn-outline-white',
                }
            ],
        });

        if($("#my-money-nav").length != 0) {
            tour.addStep({
                title: '{{ __("content.my_money") }}',
                text: '{{ __("content.take_tour_start_my_money") }}',
                attachTo: {
                    element: '#my-money-nav',
                    on: 'left'
                },
                buttons: [
                    {
                        action: tour.cancel,
                        text: '{{ __("content.close") }}',
                        classes: 'btn btn-outline-white',
                    },{

                        action: tour.back,
                        text: "{{ __('content.previous') }}",
                        classes: 'btn btn-outline-white',
                    },
                    {
                        action: tour.next,
                        text: '{{ __("content.next") }}',
                        classes: 'btn btn-outline-white',
                    }
                ],
            });
        }

        tour.addStep({
            title: '{{ __("content.my_trading_tools") }}',
            text: '{{ __("content.take_tour_start_my_trading_tools") }}',
            attachTo: {
                element: '#my-trading-tools-nav',
                on: 'left'
            },
            buttons: [
                {
                    action: tour.cancel,
                    text: '{{ __("content.close") }}',
                    classes: 'btn btn-outline-white',
                },{

                    action: tour.back,
                    text: "{{ __('content.previous') }}",
                    classes: 'btn btn-outline-white',
                },
                {
                    action: tour.next,
                    text: '{{ __("content.next") }}',
                    classes: 'btn btn-outline-white',
                }
            ],
        });

        tour.addStep({
            title: '{{ __("content.affliate_program") }}',
            text: '{{ __("content.take_tour_start_affliate_program") }}',
            attachTo: {
                element: '#affiliate-links-nav',
                on: 'left'
            },
            buttons: [
                {
                    action: tour.cancel,
                    text: '{{ __("content.close") }}',
                    classes: 'btn btn-outline-white',
                },{

                    action: tour.back,
                    text: "{{ __('content.previous') }}",
                    classes: 'btn btn-outline-white',
                },
                {
                    action: tour.next,
                    text: '{{ __("content.next") }}',
                    classes: 'btn btn-outline-white',
                }
            ],
        });

        tour.addStep({
            title: '{{ __("content.my_platforms") }}',
            text: '{{ __("content.take_tour_start_my_platforms") }}',
            attachTo: {
                element: '#download-center-nav',
                on: 'left'
            },
            buttons: [
                {
                    action: tour.cancel,
                    text: '{{ __("content.close") }}',
                    classes: 'btn btn-outline-white',
                },{

                    action: tour.back,
                    text: "{{ __('content.previous') }}",
                    classes: 'btn btn-outline-white',
                },
                {
                    action: tour.next,
                    text: '{{ __("content.next") }}',
                    classes: 'btn btn-outline-white',
                }
            ],
        });

        tour.addStep({
            title: '{{ __("content.my_tickets") }}',
            text: '{{ __("content.take_tour_start_client_support") }}',
            attachTo: {
                element: '#support-nav',
                on: 'left'
            },
            buttons: [
                {
                    action: tour.back,
                    text: "{{ __('content.previous') }}",
                    classes: 'btn btn-outline-white',
                },
                {
                    action: tour.cancel,
                    text: "{{ __('content.finish') }}",
                    classes: 'btn btn-outline-white',
                },
            ]
        });

        $('.take-tour').on("click", function () {
            clearTimeout(window.resizeEvt);
            tour.start();
        });

        if (!getCookie("ingot_tour") && screen.width > 991){
            clearTimeout(window.resizeEvt);
            tour.start();
            document.cookie = "ingot_tour=cookies accepted; expires=Sat, 01 Jan 2050 00:00:00 GMT";
        }
    });
</script>
