<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Form extends CI_Model {


    function find_career_form($limit = null, $offset = 0)
    {
        $career_forms = $this->db->order_by('id', 'asc')->get('career_form', $limit, $offset)->result_array();
        return $career_forms;
    }

    function find_enquiry_form($limit = null, $offset = 0)
    {
        $enquiry_forms = $this->db->order_by('id', 'asc')->get('enquiries', $limit, $offset)->result_array();
        return $enquiry_forms;
    }

    function career_delete($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('career_form');
    }

    function enquiry_delete($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('enquiries');
    }

}
