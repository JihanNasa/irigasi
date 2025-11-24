(function () {
   "use strict"; // Start of use strict
   var w = window;

   var def_jump = function (url) {
      w.location.assign(url);
   }

   // First, checks if it isn't implemented yet.
   if (!String.prototype.format) {
      String.prototype.format = function () {
         var args = arguments;
         return this.replace(/{(\d+)}/g, function (match, number) {
            return typeof args[number] != 'undefined' ?
               args[number] :
               match;
         });
      };
   }

   /*
   CATATANKU:
   Event object should only be passed as the FIRST function argument to an event handler.
   This is what all humane browser do, but IE is not one of them.
   Don't use any of the IE peculiarity and don't assume that all users use IE.
   */

   var navSearchKeyPress = function (ev, q, url_query, url_path, jump_jsfunc) {
      if (ev.key != 'Enter') return;
      var jump = (jump_jsfunc || def_jump);
      var x = ev.target;
      if (x.nodeName != 'INPUT') return;
      var t = x.id;
      if (t == 'ns#s') {
         q = x.value;
      } else {
         return;
      }
      q = encodeURIComponent(q);
      jump(url_path + '?' + url_query.format(q));
   }

   var navSearchClick = function (ev, q, url_query, url_path, jump_jsfunc) {
      var jump = (jump_jsfunc || def_jump);
      //
      var x = ev.target;
      if (x.nodeName == 'I') x = x.parentNode;
      if (x.nodeName != 'BUTTON') return;
      var t = x.id;
      if (t == 'ns#f') {
         x = x.parentNode;
         while (x.nodeName != 'INPUT')
            x = x.previousSibling;
         q = x.value;
      } else if (t == 'ns#c') {
         q = '';
      } else {
         return;
      }
      q = encodeURIComponent(q);
      jump(url_path + '?' + url_query.format(q));
   }

   var navPageKeyPress = function (ev, cur_page, num_pages, url_query, url_path, jump_jsfunc) {
      if (ev.key != 'Enter') return;
      var jump = (jump_jsfunc || def_jump);
      var x = ev.target;
      if (x.nodeName != 'INPUT') return;
      var t = x.id;
      var n = 0;
      if (t == 'nt#h') {
         n = parseInt(x.value) || cur_page;
      } else {
         return;
      }
      n = Math.max(Math.min(n, num_pages), 1);
      jump(url_path + '?' + url_query.format(n));
   }

   var navPageClick = function (ev, cur_page, num_pages, url_query, url_path, jump_jsfunc) {
      var n = 0;
      var def_jump = function (u) { window.location.assign(u); };
      var jump = (jump_jsfunc || def_jump);
      //
      var x = ev.target;
      if (x.nodeName == 'I') x = x.parentNode;
      if (x.nodeName != 'BUTTON') return;
      var t = x.id;
      if (t == 'nt#g') {
         while (x.nodeName != 'INPUT')
            x = x.previousSibling;
         n = parseInt(x.value) || cur_page;
      } else if (t == 'nt#f') {
         n = 1;
      } else if (t == 'nt#l') {
         n = num_pages;
      } else if (t == 'nt#p') {
         n = cur_page - 1;
      } else if (t == 'nt#n') {
         n = cur_page + 1;
      } else {
         return;
      }
      n = Math.max(Math.min(n, num_pages), 1);
      jump(url_path + '?' + url_query.format(n));
   }

   w.nsp = {
      searchKeyPress: navSearchKeyPress,
      searchClick: navSearchClick,
      pageKeyPress: navPageKeyPress,
      pageClick: navPageClick,
   };

})(); // End of use strict
