/*!
  */
(function (global, factory) {
   global.lh = factory();
})(this, (function () {
   'use strict';


   // polyfill for [].indexOf()
   // source: https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Array/indexOf
   //
   // This version tries to optimize by only checking for "in" when looking for undefined and
   // skipping the definitely fruitless NaN search. Other parts are merely cosmetic conciseness.
   // Whether it is actually faster remains to be seen.
   if (!Array.prototype.indexOf)
      Array.prototype.indexOf = (function (Object, max, min) {
         "use strict"
         return function indexOf(member, fromIndex) {
            if (this === null || this === undefined)
               throw TypeError("Array.prototype.indexOf called on null or undefined")

            var that = Object(this), Len = that.length >>> 0, i = min(fromIndex | 0, Len)
            if (i < 0) i = max(0, Len + i)
            else if (i >= Len) return -1

            if (member === void 0) {        // undefined
               for (; i !== Len; ++i) if (that[i] === void 0 && i in that) return i
            } else if (member !== member) { // NaN
               return -1 // Since NaN !== NaN, it will never be found. Fast-path it.
            } else                          // all else
               for (; i !== Len; ++i) if (that[i] === member) return i

            return -1 // if the value was not found, then return -1
         }
      })(Object, Math.max, Math.min)

   // luk: scrolling Y lib, copied & modified from
   //      https://github.com/Robbendebiene/Sliding-Scroll/blob/master/sliding-scroll.js
   /*
    * y: the y coordinate to scroll, 0 = top
    * duration: scroll duration in milliseconds; default is 0 (no transition)
    * element: the html element that should be scrolled ; default is the main scrolling element
    */
   var scrollToY = function (y, duration = 1000, element = document.scrollingElement) {
      // cancel if already on target position
      if (element.scrollTop === y) return;

      const cosParameter = (element.scrollTop - y) / 2;
      let scrollCount = 0, oldTimestamp = null;

      var step = function (newTimestamp) {
         if (oldTimestamp !== null) {
            // if duration is 0 scrollCount will be Infinity
            scrollCount += Math.PI * (newTimestamp - oldTimestamp) / duration;
            if (scrollCount >= Math.PI) return element.scrollTop = y;
            element.scrollTop = cosParameter + y + cosParameter * Math.cos(scrollCount);
         }
         oldTimestamp = newTimestamp;
         window.requestAnimationFrame(step);
      }
      window.requestAnimationFrame(step);
   }

   /*
    * duration: scroll duration in milliseconds; default is 0 (no transition)
    * this function is using the scrollToY function
    */
   var scrollToTop = function (duration = 1000) {
      scrollToY(0, duration, document.scrollingElement);
   }

   /*
    * id: the id of the element as a string that should be scrolled to
    * duration: scroll duration in milliseconds; default is 0 (no transition)
    * this function is using the scrollToY function on the main scrolling element
    */
   var scrollToId = function (id, duration = 1000) {
      var offset = Math.round(document.getElementById(id).getBoundingClientRect().top);
      scrollToY(document.scrollingElement.scrollTop + offset, duration);
   }

   /*
    * element: the node object that should be scrolled to
    * duration: scroll duration in milliseconds; default is 0 (no transition)
    * this function is using the scrollToY function on the main scrolling element
    */
   var scrollToElement = function (element, duration = 1000) {
      var offset = Math.round(element.getBoundingClientRect().top);
      scrollToY(document.scrollingElement.scrollTop + offset, duration);
   }

   var lh_toggleClass = function (element, className) {
      var c = element.classList;
      if (c.contains(className))
         c.remove(className)
      else
         c.add(className);
   }

   var lh_windowWidth = function () {
      return (document.documentElement.clientWidth || document.body.clientWidth);
   }

   var lh_windowHeight = function () {
      return (document.documentElement.clientHeight || document.body.clientHeight);
   }

   function addClass(element, classNAME) {
      element.classList.add(classNAME);
   }

   function hasClass(element, classNAME) {
      return element.classList.contains(classNAME)
   }

   function removeClass(element, classNAME) {
      element.classList.remove(classNAME);
   }

   function on(element, event, handler, options) {
      options = options || false;
      element.addEventListener(event, handler, options);
   }

   function off(element, event, handler, options) {
      options = options || false;
      element.removeEventListener(event, handler, options);
   }

   function one(element, event, handler, options) {
      on(element, event, function handlerWrapper(e) {
         if (e.target === element) {
            handler(e);
            off(element, event, handlerWrapper, options);
         }
      }, options);
   }

   function queryElement(selector, parent) {
      var lookUp = parent && parent instanceof Element ? parent : document;
      return selector instanceof Element ? selector : lookUp.querySelector(selector);
   }

   var lh_queryElementAll = function (selector, parent) {
      var lookUp = parent && parent instanceof Element ? parent : document;
      return selector instanceof Element ? [selector] : lookUp.querySelectorAll(selector);
   }

   var defer = function (method) {
      if (window.jQuery) {
         method.call();
      } else {
         setTimeout(function () { defer(method) }, 10);
      }
   }

   // wait for document ready
   var lh_doc_onloaded = function (callback) {
      document.body ? callback() : one(document, 'DOMContentLoaded', callback);
   }

   // wait for document ready, and jQuery ready
   // just in case jQuery also needed
   var jQuery_onLoaded = function (method) {
      lh_doc_onloaded(() => {
         try { defer(method); }
         catch (e) { console.log(e); }
      });
   }

   var isMobileBrowser = function () {
      // cloned from: http://detectmobilebrowsers.com/
      var a = navigator.userAgent || navigator.vendor || window.opera;
      return /(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i.test(a) || /1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(a.substr(0, 4))
   }

   function parseNumber(value, locales = navigator.languages) {
      const example = Intl.NumberFormat(locales).format(1.1);
      const cleanPattern = new RegExp(`[^-+0-9${example.charAt(1)}]`, 'g');
      const cleaned = value.replace(cleanPattern, '');
      const normalized = cleaned.replace(example.charAt(1), '.');

      return parseFloat(normalized);
   }

   // jika ingin input format angka, gunakan class="lh-input-angka"
   lh_doc_onloaded(() => {
      const locale_id = "id-ID";
      var formatter = new Intl.NumberFormat(locale_id);
      var cleanformatter = new Intl.NumberFormat(locale_id, { useGrouping: false });
      lh.queryElementAll(".lh-input-angka").forEach((e) => {
         // e.value = e.value == "" ? "" : formatter.format(parseNumber(e.value))
         lh.on(e, "focus", (e) => {
            var el = e.target;
            el.value = el.value == "" ? "" : cleanformatter.format(parseNumber(el.value, locale_id));
         });
         lh.on(e, "blur", (e) => {
            var el = e.target;
            el.value = el.value == "" ? "" : formatter.format(parseNumber(el.value, locale_id))
         });
      });
   });

   var XHR = function () {
      return window.XMLHttpRequest ?
         function () { return new XMLHttpRequest() }
         :
         function () { new ActiveXObject("Microsoft.XMLHTTP") };
   }();

   var xhrGet = function (url, onsuccess, onfailure) {
      try {
         var xmlhttp = new XHR();
         // var url = "myTutorials.txt";

         xmlhttp.onreadystatechange = function () {
            if (this.readyState == 4) {
               if (this.status == 200) {
                  onsuccess(this.responseText);
               } else {
                  if (onfailure) onfailure(this.responseText);
               }
            }
         };
         xmlhttp.open("GET", url, true);
         xmlhttp.send();
      } catch (e) {
         console.log(e);
      }
   }

   // contoh penggunaan:
   // <div style="width:400; height:240">
   // <img src=... onload="lh.imgFit(this)"  style="visibility:hidden"/>
   // </div>
   function imgFit(el) {
      if (el.width >= el.height) {
         el.style.width = "100%";
      } else {
         el.style.height = "100%";
      }
      el.style.visibility = 'visible';
   }

   function imgFull(el) {
      if (el.width <= el.height) {
         el.style.width = "100%";
      } else {
         el.style.height = "100%";
      }
      el.style.visibility = 'visible';
   }

   // contoh:
   // event = 'onchange', 'onclick', ....
   function on_event(el, event, handler) {
      var old = el[event];
      el[event] = (e) => {
         old && old(e)
         handler(e);
      }
   }

   const index_umd = {
      /* luk: tambahan */
      queryElement: queryElement,
      queryElementAll: lh_queryElementAll,
      on_event: on_event,
      on: on,
      off: off,
      one: one,
      doc_onLoaded: lh_doc_onloaded,
      hasClass: hasClass,
      addClass: addClass,
      removeClass: removeClass,
      toggleClass: lh_toggleClass,
      windowWidth: lh_windowWidth,
      windowHeight: lh_windowHeight,
      scrollToTop: scrollToTop,
      scrollToId: scrollToId,
      parseNumber: parseNumber,
      scrollToElement: scrollToElement,
      jQuery_onLoaded: jQuery_onLoaded,
      isMobileBrowser: isMobileBrowser,
      xhrGet: xhrGet,
      imgFit: imgFit,
      imgFull: imgFull,
   };

   return index_umd;

}));
