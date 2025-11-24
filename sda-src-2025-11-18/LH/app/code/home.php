<?php

class home extends CHtmlCode
{
   function __construct()
   {
      parent::__construct("Irigasi Jawa Barat");
   }

   function form_action()
   {
      $l = last_url_link();
      return "." . (starts_with($l, $this->access_path) ? "" : "/?l=" . encode64_url($l));
   }

   function page_content()
   {
      // $exit_msg = $this->exit_msg;
      include_once app_html_file("welcome");
   }
}
