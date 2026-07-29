function debounce(fn, delay) {
  let timer = null;
  return () => {
    const context = this;
    const args = arguments;
    clearTimeout(timer);
    timer = setTimeout(() => {
      fn.apply(context, args);
    }, delay);
  };
}

function throttle(fn, threshold, scope) {
  threshold = threshold || 250;
  let last;
  let deferTimer;

  return () => {
    const context = scope || this;
    const now = new Date();
    const args = arguments;

    if (last && now < last + threshold) {
      clearTimeout(deferTimer);
      deferTimer = setTimeout(() => {
        last = now;
        fn.apply(context, args);
      }, threshold);
    } else {
      last = now;
      fn.apply(context, args);
    }
  };
}

function loadImages(handler) {
  const images = document.querySelectorAll("img, .preload");
  const imageCount = images.length;
  let index = 0;
  if (imageCount >= 0 && !null) {
    document.imgWatcher({
      selector: "img, .preload",

      progress: img => {
        index++;
        img.element.classList.add("loaded");
      },

      always: () => {
        handler();
      },
      done: () => {
        handler();
      }
    });
  } else {
    handler();
  }
}

($ => {
  const Sage = {
    // All pages
    common: {
      init: () => {
        const body = document.querySelector("body");
        const menu_trigger = document.querySelector(".menu_trigger");
        const logo_trigger = document.querySelector(".logo_trigger");
        const menuItems = [].slice.call(
          document.querySelectorAll(".menu-item a")
        );
        const video = document.getElementById("video");

        let vh = window.innerHeight * 0.01;
        // Then we set the value in the --vh custom property to the root of the document
        document.documentElement.style.setProperty('--vh', `${vh}px`);

        // Detect Device Type
        if (/Android|webOS|iPhone|iPod|BlackBerry/i.test(navigator.userAgent)) {
          // When ready, auto-scroll 1px to hide URL bar
          window.addEventListener("load", function () {
              // Set a timeout...
              setTimeout(function () {
                  // Hide the address bar!
                  window.scrollTo(0, 1);
              }, 0);
          });
        }

        /**
        * Check if video can play, and play it
        */
        if (video) {
          video.addEventListener("canplay", function() {
            video.play();
          });
        }

        const initDescriptionHandler = () => {
          const descriptionOpener = document.querySelector(
            "button[name=open__description]"
          );
          const descriptionCloser = document.querySelector(
            "button[name=close__description]"
          );
          const $description = $(".item-content .container");
          if (descriptionOpener) {
            descriptionOpener.addEventListener("click", function() {
              // open description
              $description.addClass("visible");
            });
          }
          if (descriptionCloser) {
            descriptionCloser.addEventListener("click", function() {
              // close description
              $description.removeClass("visible");
            });
          }
        };

        const menuHandler = () => {
          body.classList.toggle(
            "menu-open",
            !body.classList.contains("menu-open")
          );
        };

        const setMenuOpener = () => {
          const button = body.querySelector("button.menu");

          if (button) {
            body
              .querySelector("button.menu")
              .addEventListener("click", menuHandler);
          }
        };

        function initSlider() {
          // je suis soit dans une page single soit catégorie
          let $singleSlider = $(".single__slider");
          // single slider horizontal
          // cat slider vertical

          if ($singleSlider.length) {
            $singleSlider.glide({
              type: "carousel",
              autoplay: false
            });
          }
        }

        const afterLoading = container => {
          // init slider
          initSlider();
          loadImages(() => {
            body.classList.remove("loading");
            body.classList.add("imgs-loaded");
          });
          setMenuOpener();
          initDescriptionHandler();
          //console.log("after loaded");
          window.scroll(0, 0); // a changer si on est dans le cas d'un retour en arriere
        };

        const ajaxLoaderOptions = {
          wrapper: "body",
          anchors:
            'a[href*="' +
            window.location.host +
            '"]:not([target="_blank"]):not([href*="#"]):not([href*="/wp-admin/"]):not([href*="/uploads/"]):not([href*="wp-login.php"])',
          container: "main",
          waitBeforeLoading: 500,

          beforeLoading: () => {
            //console.log("beforeLoading");
            body.classList.add("loading");
            if (body.classList.contains("post-nav-open")) {
              body.classList.remove("post-nav-open");
            }
            if (body.classList.contains("imgs-loaded")) {
              body.classList.remove("imgs-loaded");
            }
          },

          afterLoading: afterLoading
        };

        function goTo(direction) {
          const post = document.querySelector(".item-content");
          const link = document.querySelector(
            '[data-direction="' + direction + '"]'
          );
          const noOverlays =
            !body.classList.contains("modal-open") &&
            !body.classList.contains("menu-open");

          if (post && noOverlays) {
            link.click();
          }
        }

        initSlider();
        setMenuOpener();
        initDescriptionHandler();
        loadImages(() => {
          body.classList.remove("loading");
          body.classList.add("imgs-loaded");
        });

        document.ajaxLoader(ajaxLoaderOptions);

        // menu_trigger.addEventListener("click", e => {
        //   if (e.button !== 1) {
        //     menuHandler();
        //     e.preventDefault();
        //   }
        // });
        logo_trigger.addEventListener("click", e => {
          if (e.button !== 1) {
            menuHandler();
            e.preventDefault();
          }
        });

        menuItems.map(item =>
          item.addEventListener("click", () => {
            const container = item.parentNode;
            const current = container.parentNode.querySelector(
              ".current-menu-item"
            );

            container.classList.add("current-menu-item");

            if (current) {
              current.classList.remove("current-menu-item");
            }

            menuHandler();
          })
        );

        // Search
        /*
        searchForm.addEventListener('submit', e => {
          const input = searchForm.querySelector('.search-field')
          const url = input.value ? searchForm.getAttribute('action') + '?s=' + input.value : null

          e.preventDefault()

          if (url) {
            document.ajaxLoader({
              container: 'main',
              ajaxUrl: url,
              waitBeforeLoading: 500,
              beforeLoading: () => {
                history.pushState(null, 'Résultats de la recherche', url)
                body.classList.add('loading')
                body.classList.remove('post-nav-open')
              },
              afterLoading: afterLoading
            })
            input.value = ''

            menuHandler()
          }
        })
        */

      }
    }
  };

  // The routing fires all common scripts, followed by the page specific scripts.
  // Add additional events for more control over timing e.g. a finalize event
  const UTIL = {
    fire: (func, funcname, args) => {
      const namespace = Sage;
      let fire;

      funcname = funcname === undefined ? "init" : funcname;
      fire = func !== "";
      fire = fire && namespace[func];
      fire = fire && typeof namespace[func][funcname] === "function";

      if (fire) {
        namespace[func][funcname](args);
      }
    },
    loadEvents: () => {
      const classes = document.body.className.replace(/-/g, "_").split(/\s+/);

      UTIL.fire("common");

      // Fire page-specific init JS, and then finalize JS
      classes.forEach(classnm => {
        UTIL.fire(classnm);
        UTIL.fire(classnm, "finalize");
      });

      // Fire common finalize JS
      UTIL.fire("common", "finalize");
    }
  };

  function ready(fn) {
    if (document.readyState !== "loading") {
      fn();
    } else {
      document.addEventListener("DOMContentLoaded", fn);
    }
  }

  ready(UTIL.loadEvents);
})(jQuery);
