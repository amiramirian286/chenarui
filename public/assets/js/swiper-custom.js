// پیدا کردن المان
const swiperElement = document.querySelector(".swiper");

// فقط اگر المان در صفحه وجود داشت، Swiper را بساز
if (swiperElement) {
  var swiper = new Swiper(".swiper", {
    effect: "coverflow",
    grabCursor: true,
    centeredSlides: true,
    coverflowEffect: {
      rotate: 0,
      stretch: 0,
      depth: 100,
      modifier: 2.5
    },
    keyboard: {
      enabled: true
    },
    mousewheel: {
      thresholdDelta: 70
    },
    spaceBetween: 30,
    loop: false,
    breakpoints: {
      640: {
        slidesPerView: 2
      },
      1024: {
        slidesPerView: 3
      }
    }
  });

  // فقط اگر swiper با موفقیت ساخته شد، slideTo را صدا بزن
  if (swiper) {
    swiper.slideTo(1, false, false);
  }
}
