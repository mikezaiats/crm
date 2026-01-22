$(function () {
    $("form").attr('autocomplete', 'new-password');

    $("img").on("contextmenu", function (e) {
        return false;
    });

    if ($.isFunction($.fn.appear)) {
        $(".counter-count").appear(function () {
            $(this).each(function () {
                $(this).prop("Counter", 0).animate({
                    Counter: $(this).text()
                }, {
                    duration: 5000,
                    easing: "swing",
                    step: function (now) {
                        $(this).text(Math.ceil(now));
                    }
                });
            });
        });
    }

    var currentNavbarPosition = 0,
        miniNavbar = $(".mini-menu"),
        navbar = $(".header");

    var miniNavbarHeight = miniNavbar.height();
    var viewportWidth = $(window).width();

    $(window).scroll(function () {
        var windowPosition = $(window).scrollTop();
        if (currentNavbarPosition < windowPosition && windowPosition >= miniNavbarHeight && viewportWidth > 767) {
            miniNavbar.slideUp(250);
        } else if (currentNavbarPosition >= windowPosition && !(windowPosition <= miniNavbarHeight)) {
            miniNavbar.slideDown(250);
        }
        if (windowPosition >= miniNavbarHeight && viewportWidth > 767) {
            navbar.addClass("bg-iblack");
        } else {
            navbar.removeClass("bg-iblack");
        }
        currentNavbarPosition = windowPosition;

        if ($(this).scrollTop() >= $(this).height() / 2) {
            $('.arrow-top').addClass('lg:block');
        } else {
            $('.arrow-top').removeClass('lg:block');
        }
    });

    // smooth scroll navbar
    $("a[href^='#'].scroll-to").on("click", function (e) {
        e.preventDefault();
        var hash = this.hash;
        $("html, body").animate({
                scrollTop: $(this.hash).offset().top - 85
            },
            250,
            function () {
                window.location.hash = hash;
            }
        );
    });

    $('#return-to-top').click(function () {
        $('body,html').animate({
            scrollTop: 0
        }, 250);
    });

    $('.ticket-type').append('<a class="show-full-response text-danger text-center pointer">show</a>');

    $('.show-full-response').on('click', function () {
        $(this).closest('table').toggleClass('full-response');
    });

    if ($.isFunction($.fn.youtube_background)) {
        $('[data-youtube], [data-vbg]').youtube_background();
    }

    let ctx = document.getElementById('kpiDashboard')
    if (ctx) {
        ctx = ctx.getContext('2d');

        const datasets = [];

        const chartColors = generateRandomColors(Object.keys(chartData).length);

        for (const [index, [name, data]] of Object.entries(Object.entries(chartData))) {
            const color = chartColors[index % chartColors.length];
            const dataset = {
                label: name,
                data: getLast6MonthsData(data),
                borderColor: color,
                backgroundColor: color.replace('rgb', 'rgba').replace(')', ', 0.6)'),
            };
            datasets.push(dataset);
        }

        const data = {
            labels: last6Months,
            datasets: datasets
        };

        const config = {
            type: 'bar',
            data: data,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Oldest Transactions Chart'
                    }
                }
            },
        };

        const myChart = new Chart(ctx, config);

        function getLast6MonthsData(data) {
            const last6MonthsData = [];
            const today = new Date();

            for (let i = 5; i >= 0; i--) {
                const previousMonth = new Date(today);
                previousMonth.setMonth(today.getMonth() - i);
                const previousMonthIndex = previousMonth.getMonth() + 1;

                const monthData = data.find(item => item.month === previousMonthIndex);

                last6MonthsData.push(monthData ? monthData.count : 0);
            }
            return last6MonthsData;
        }

        function generateRandomColors(numColors) {
            let colors = [];
            while (colors.length < numColors) {
                let red = Math.floor(Math.random() * 256);
                let green = Math.floor(Math.random() * 256);
                let blue = Math.floor(Math.random() * 256);
                let color = `rgb(${red}, ${green}, ${blue})`;

				if (!colors.includes(color)) {
					colors.push(color);
				}
			}

			return colors;
		}
	}
});

$('.custom-file-input').on('change', function () {
    var fileName = $(this).val().split('\\').pop();
    var label = $(this).siblings('.custom-file-label');

    if (label.data('default-title') === undefined) {
        label.data('default-title', label.html());
    }

    if (fileName === '') {
        label.removeClass("selected").html(label.data('default-title'));
    } else {
        label.addClass("selected").html(fileName);
    }
});

$('.accept-cookie').on('click', function () {
    document.cookie = "ingot_cookies_uses=cookies accepted; expires=Sat, 01 Jan 2050 00:00:00 GMT";
    $(".alert-cookies").hide(300);
});

$('.tutorial-cookie').on('click', function () {
    $(".site-tutorial-video").hide(300);
});

// Faqs forms
$('.btn-helpfull').on('click', function () {
    $(".helpfull-section").show();
    $(".unhelpfull-section").hide();
});

$('.btn-unhelpfull').on('click', function () {
    $(".unhelpfull-section").show();
    $(".helpfull-section").hide();
});

$('.onclick').on('click', function () {
    href = $(this).data("url");
    if (href) {
        window.location.href = href;
    }
});
