<?php


class api_refs_masa_tanggal extends CJsonCode{

	private $tb;

	function __construct() {
		parent::__construct();
		include_once app_data_file('masa-tanam');
		$this->tb = new DMasa();
	}

	function data_to_send() {
	    return $this->tb->get_select_masa_tanggal();
	}
}
