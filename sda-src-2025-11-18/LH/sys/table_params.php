<?php

$table_params = array();
$table_params['fw_session'] = array(
    "id VARCHAR(40) DEFAULT '0' NOT NULL,
	ip VARCHAR(45) DEFAULT '0' NOT NULL,
	last_activity numeric(10) DEFAULT '0' NOT NULL,
	user_agent VARCHAR(120) DEFAULT '' NOT NULL,
	anti_forgery VARCHAR(70) DEFAULT NULL,
	user_data VARCHAR(32000) DEFAULT '{}' NOT NULL,
	user_id numeric(11) DEFAULT '0' NOT NULL,
	CONSTRAINT lh_sessions_pk PRIMARY KEY (id)",
    null
);
