<?php

namespace App\Models;

use CodeIgniter\Model;

class Qdb extends Model {

	public $db;
	function __construct() {
		$this->db = \Config\Database::connect();
    }
    public function lastQuery(){
		echo $this->db->getLastQuery();die;
	}
	public function getLastQuery(){
		return $this->db->getLastQuery();
	}
   
    public function put_data( $table_name, $what = array() , $type = 'single'){  //batch
		$table = $this->db->table( $table_name );
		if($type == 'single'){
			$r = $table->insert($what);
			return $this->db->insertID();
		}elseif($type == 'batch'){
			$table->insertBatch($what);
			return $this->db->insertID();
		}

    }
	
    
    public function set_data( $table_name, $what = array() , $where = array()){
		$table = $this->db->table( $table_name );
        $table->where($where);
		return $table->update($what);
    }
	
	public function delete_data( $table_name, $what = array() ){
		$table = $this->db->table( $table_name );
		$table->where($what);
        return $table->delete();
    }
	
	
	public function query( $query, $return = true ){
		$db = db_connect();
		$query = $this->db->query( $query );
		$this->db->close();
		if($return){
			return $query->getResultArray();
		}
	}

	function select_data($field , $table , $where = '' , $limit = '' , $join_array = '',$order='',$like = '' ,$group = '',$having = ''){
		$table = $this->db->table( $table );
		$table->select($field);
		
		if($where != ""){
			$table->where($where);
		}

		if($join_array != ''){
			if(in_array('multiple',$join_array)){
				foreach($join_array['1'] as $joinArray){
					if(isset($joinArray[2])){
						$table->join($joinArray[0], $joinArray[1],$joinArray[2]);	
					}else{
						$table->join($joinArray[0], $joinArray[1]);
					}
					
				}
			}else{
				// print_r($join_array);die;
				if(isset($join_array[2])){
					$table->join($join_array[0], $join_array[1], $join_array[2]);
				}else{
					
					$table->join($join_array[0], $join_array[1]);
				}
			}
		}
		if($limit != ""){
			if(is_array($limit)){
				$table->limit($limit['0'] , $limit['1']);
			}else{
				$table->limit($limit);
			}

		}
		if($having != ""){
			$table->having($having);
		}
		if($order != ""){
			if(is_array($order) && in_array('multiple',$order)){
				foreach($order['1'] as $orderArr){
					$table->orderBy($orderArr['0'] , $orderArr['1']);
				}
			}else{
				if(is_array($order)){
					$table->orderBy($order['0'] , $order['1']);
				}else{
					$table->orderBy($order);
				}
			}
		}
		if($group != ""){
			$this->db->group_by($group);
		}
		if($like != ""){
			$like_key = explode(',',$like['0']);
			$like_data = explode(',',$like['1']);
			for($i='0'; $i<count($like_key); $i++){
				if($like_data[$i] != ''){
					$table->like($like_key[$i] , $like_data[$i]);
				}
			} 
		}
		return $table->get()->getResultArray();
	}
	
	/* WITH SINGLE TABLE */
	public function get_datatable_json($field , $table , $where = '' , $limit = '' , $join_array = '',$order_array='')
	{
		$table = $this->db->table( $table );
		// error_reporting(E_ALL);
		// ini_set('display_errors', 1);
		$get_data = $_GET;
		$dt_table = $table;
		//$sort_column = array(false, true, true, false, false, false);
		$sort_column = array();
		
		$dt_columns = $field;
		
		//Pagination
		if(isset($get_data['start']) && $get_data['length'] != '-1') {
			$table->limit(intVal($get_data['length']), intVal($get_data['start']));
		}

		//Sorting
		//print_r($get_data['order']);
		if(isset($get_data['order'])) {
				$sort_column = $dt_columns[$get_data['order'][0]['column']];

				if(strstr($sort_column, "as") !== false) {
					$temp_sort_column = explode(" as ", $sort_column);
					$table->orderBy($temp_sort_column[1], ($get_data['order'][0]['dir'] === 'asc' ? 'asc' : 'desc'));
				} else {
					$table->orderBy($sort_column, ($get_data['order'][0]['dir'] === 'asc' ? 'asc' : 'desc'));
				}
		} else {
			if($order_array != ''){
				$table->orderBy($order_array[0], $order_array[1]);
			}
		}
		
		if ( isset($get_data['search']) && $get_data['search']['value'] != "" ) {
			$table->groupStart();       
			for ( $i=0 ; $i<count($dt_columns) ; $i++ ) {
				if ( isset($get_data['search']['value']) && $get_data['search']['value'] != "" ) {
					$search_column = $dt_columns[$i];
					$search_column_flag = $dt_columns[$i];
					if($search_column_flag){
						if(strstr($search_column, "as") !== false) {
							$temp_search_colm = explode(" as ", $search_column);
							$table->orLike($temp_search_colm[0], $get_data['search']['value'], 'both'); 
						} else {
							$table->orLike($search_column, $get_data['search']['value'], 'both'); 
						}
					}
				}
			}
			$table->groupEnd();       
		}

		$table->select('SQL_CALC_FOUND_ROWS '.str_replace(' , ', ' ', implode(', ', $dt_columns)), false);
		// $table->from();
		if($where != NULL)
		{
			$table->where($where);
		}

		if($join_array != ''){
			if(in_array('multiple',$join_array)){
				foreach($join_array['1'] as $joinArray){
					$table->join($joinArray[0], $joinArray[1], $joinArray[2]);
				}
			}else{
				$table->join($join_array[0], $join_array[1], $joinArray[2]);
			}
		}
		$dt_result = $table->get() or die( 'MySQL Error: ' . $table->_error_number() ); 
		
		$dt_filtered_total = $table->where($where)->countAllResults(); //Calculate total number of filtered rows
		
		$dt_total = $table->select('COUNT(id)')->countAllResults();//Calculate total number of rows
		
		$output = array(
			"draw" => intval(@$get_data['draw']),
			"recordsTotal" => $dt_total,
			"recordsFiltered" => $dt_filtered_total,
			"data" => array()
		);

		foreach ($dt_result->getResultArray() as $aRow) {
			$output['data'][] = $aRow;
		}
		return $output;
	}

	public function aggregate_data($table, $field_nm, $function, $where = null, $join_array = null, $limit = null, $group = null)
	{
		$db = \Config\Database::connect(); // Connect to the database
		$builder = $db->table($table);

		// Select the aggregate function
		$builder->select("$function($field_nm) AS MyFun");

		// Apply the where condition if provided
		if (!empty($where)) {
			$builder->where($where);
		}

		// Handle join conditions if provided
		if (!empty($join_array)) {
			if (is_array($join_array) && isset($join_array['multiple'])) {
				foreach ($join_array['1'] as $joinArray) {
					if (isset($joinArray[2])) {
						$builder->join($joinArray[0], $joinArray[1], $joinArray[2]);
					} else {
						$builder->join($joinArray[0], $joinArray[1]);
					}
				}
			} else {
				if (isset($join_array[2])) {
					$builder->join($join_array[0], $join_array[1], $join_array[2]);
				} else {
					$builder->join($join_array[0], $join_array[1]);
				}
			}
		}

		// Apply the limit if provided
		if (!empty($limit)) {
			if (is_array($limit)) {
				$builder->limit($limit[0], $limit[1]);
			} else {
				$builder->limit($limit);
			}
		}

		// Apply group by if provided
		if (!empty($group)) {
			$builder->groupBy($group);
		}

		// Execute the query and fetch the result
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			$result = $query->getRowArray();
			return $result['MyFun'] ?? 0;
		}

		return 0;
	}

}
?>