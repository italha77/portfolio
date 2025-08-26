<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Common_model extends CI_Model
{
    
     // get table count
    public function get_count($table){

        return $this->db->count_all($table);
    }

    // get id by slug
    public function getIdBySlug($where,$table){

        $this->db->select('id');
        $this->db->from($table);
        $this->db->where($where);
        $query = $this->db->get();
        $row=$query->result();
        return $row[0]->id;
    }

    public function getMaxId($table,$where=''){
        if($where==''){
            $this->db->select_max('id');
            $this->db->from($table);
            $query = $this->db->get();
            $row=$query->result();
            return $row[0]->id; 
        }
        else{
            $this->db->select_max('id');
            $this->db->from($table);
            $this->db->where($where);
            $query = $this->db->get();
            $row=$query->result();
            return $row[0]->id; 
        }
        
    }

    // get table count
    public function get_count_by_ids($where,$table){
        $this->db->from($table);
        $this->db->where($where);
        return $num_rows = $this->db->count_all_results();
    }


    //-- insert function
	public function insert($data,$table){
        $this->db->insert($table,$data);        
        return $this->db->insert_id();
    }

    //-- edit function
    function edit_option($action, $id, $table){
        $this->db->where('id',$id);
        $this->db->update($table,$action);
        return;
    } 

    //-- update function
    function update($action, $id, $table){
        $this->db->where('id',$id);
        $this->db->update($table,$action);
        return true;
    } 

    // update by multiple ids
    function updateByids($data, $ids, $table){
        $this->db->where($ids);
        $this->db->update($table,$data);
        return true;
    } 

    // update by in Operator
    function updateByIn($data, $ids, $table){
        $this->db->where_in('id', $ids);
        $this->db->update($table,$data);
        // echo $this->db->last_query();
        return true;
    } 

    //-- delete function
    function delete($id,$table){
        $this->db->delete($table, array('id' => $id));
        return true;
    }

    //-- delete by ids
    function deleteByids($where,$table){
        $this->db->delete($table, $where);
        return true;
    }

    //-- select function
    function select($table,$select,$field='id',$sort='ASC'){
        $this->db->select($select);
        $this->db->from($table);
        $this->db->order_by($field,$sort);
        $query = $this->db->get();
        $row=$query->result_array();  
        return $row;
    }

    //-- select function
    function selectWhere($table,$where,$sort='ASC',$sort_by='id'){
        $this->db->select('*');
        $this->db->from($table);
        $this->db->where($where);
        $this->db->order_by($sort_by,$sort);
        $query = $this->db->get();
        $row=$query->result();  
        return $row;
    }

    //-- select by id
    function selectByid($id,$table){

        $this->db->select();
        $this->db->from($table);
        $this->db->where('id', $id);
        $query = $this->db->get();
        $row=$query->result();
        if(!empty($row))
            return $row[0];
        else
            return false;
    }

    // select by in operator
    function selectByidsIN($ids,$table, $limit='', $start='', $brands='',$order_by=''){
        $this->db->select('*');
        $this->db->from($table);
        $this->db->where_in('status', '1');
        $this->db->where_in('id', $ids);
        if($brands!=''){
            $ids=explode(',', $brands);
            $this->db->where_in('brand_id', $ids);
        }
        if($limit!=0 OR $limit!=''){
          $this->db->limit($limit, $start);
        }
        
        $query = $this->db->get();

        // echo $this->db->last_query();

        return $row=$query->result();
    }

    // select by in operator
    function selectByidsINWhere($ids,$table, $limit='', $start=''){
        $this->db->select('*');
        $this->db->from($table);
        if($limit!=0){
          $this->db->limit($limit, $start);
        }
        $query = $this->db->get();
        
        // echo $this->db->last_query();

        return $row=$query->result();
    }

     //-- select by id with parametes
    function selectByidParam($id,$table,$param){
        $this->db->select();
        $this->db->from($table);
        $this->db->where('id', $id);
        $query = $this->db->get();
        $row=$query->result();
        return $row[0]->$param;
    }

    //-- select by ids with parametes
    function selectByidsParam($ids,$table,$param){
        $this->db->select();
        $this->db->from($table);
        $this->db->where($ids);
        $query = $this->db->get();
        $row=$query->result();
        if($row)
            return $row[0]->$param;
        else
            return '';
        
    }

    //-- select by ids
    function selectByids($ids,$table,$sort_by='',$sort='DESC'){
        $this->db->select();
        $this->db->from($table);
        $this->db->where($ids);
        if($sort_by!=''){
            $this->db->order_by($sort_by,$sort);
        }
        $query = $this->db->get();
        $query = $query->result(); 

        // echo $this->db->last_query();

        return $query;
    }  
    
    //-- select by id with parametes
    function selectByfieldParam($id,$field,$table,$param){
        $this->db->select();
        $this->db->from($table);
        $this->db->where($field, $id);
        $query = $this->db->get();
        $row=$query->result();
        return $row[0]->$param;
    }
    
  public function get_state_name($id)
    {
        $id = clean_number($id);
        $this->db->where('states.id', $id);
        $query = $this->db->get('states');
        $sql=$query->row();
        return $sql->name;
    }
    
    public function get_city_name($id)
    {
        $id = clean_number($id);
        $this->db->where('cities.id', $id);
        $query = $this->db->get('cities');
        $sql= $query->row();
        return $sql->name;
    }




  public function state_list()
    {
        $query = $this->db->query("SELECT * FROM states WHERE id='1568' order by name");
        $count = $query->num_rows();
        $data  = array();
        foreach ($query->result_array() as $row) {
            $id   = $row['id'];
            $name = $row['name'];
            
            $resultpost[] = array(
                "id" => $id,
                "name" => $name
            );
        }
 
        return $resultpost;
    }
    
    public function city_list($state_id='1568')
    {
        $query = $this->db->query("SELECT * FROM cities WHERE state_id='$state_id' AND id='17423' order by name");
        $count = $query->num_rows();
        $data  = array();
        foreach ($query->result_array() as $row) {
            $id   = $row['id'];
            $name = $row['name'];
            
            $resultpost[] = array(
                "id" => $id,
                "name" => $name
            );
        }
 
        return $resultpost;
    }
	
	
	
	  
    //Unique Code Starts
    public function unique_code_manager(){	
		$unique_code = $this->generateuniquecode();
		$check_inv_exist = $this->db->query("SELECT unique_code FROM `orders` WHERE unique_code='$unique_code' LIMIT 1");
        if ($check_inv_exist->num_rows() == 0) {
            return $unique_code;
        } 
        else {
		    $unique_code_new = $this->generateuniquecode();
            $count = $this->db->query("SELECT unique_code FROM `orders` WHERE unique_code='$unique_code_new' LIMIT 1");

            if ($count > 0) {
                // if new_invoice_id already exists
                $this->unique_code_manager($unique_code_new);
            } else {   
                return $unique_code_new;
            }
        }
    }
    

    public function generateuniquecode($digits = 7){
        $i = 0; //counter
        $pin = ""; 
        while($i < $digits){
            $pin .= mt_rand(1, 9);
            $i++;
        }
        return $pin;
    }
	
    public function getNameById($table,$field,$id) {
        $this->db->select($field);
        $this->db->where('id', $id);
        $query = $this->db->get($table);
        if($query->num_rows()>0){
         $sql= $query->row();
         return $sql->$field;
        }
        else{
         return '';
        }
    }
    
    public function getSingleById($table,$field,$id) {
        $this->db->select($field);
        $this->db->where('id', $id);
        $query = $this->db->get($table);
        if($query->num_rows()>0){
         $sql= $query->row();
         return $sql;
        }
        else{
         return array();
        }
    }
     
    
    public function getBulkNameIds($table,$field,$id) {
        $query = $this->db->query("SELECT $field FROM $table WHERE FIND_IN_SET(id, '$id')");
         $data  = array();
        foreach ($query->result_array() as $key => $row) {
            $name = $row[$field];
            $data[$key] = $name;
        }
       $new_data=implode(",",$data);
       return $new_data;
    }
    
    
}