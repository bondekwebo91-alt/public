<?php

get_header();
$data_form = $_POST;
create_id_card($data_form["name"], $data_form["age"], $data_form["email"], $data_form["gender"]);

require_once "components/form.php";

get_footer();
