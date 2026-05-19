<?php
namespace App\Models;

use CodeIgniter\Model;

class DBfile extends Model {
	
	public function __construct()
  	{
    	parent::__construct();
		$this->db = \Config\Database::connect();
  	}

    public function get_data( $table_name , $where = array() , $field = '*' , $limit = array() , $orderBy = "" , $isDistinct = ""){
		$builder = $this->db->table($table_name);
		$builder->select($field);
		// $this->updateArrayValues($where);
		$builder->where($where);
		if(!empty($limit)){
			if(isset($limit[1]))
				$builder->limit($limit[0], $limit[1]); // 0:number of rows, 1:starting rows
			else
				$builder->limit($limit[0]); // 0:number of rows
		}
		if( $orderBy != "" )
		{
			if( !is_array($orderBy) ){
				$odr = explode(',',$orderBy);
				for( $i = 0 ; $i < count($odr) ; $i++ ){
					$temp = explode(' ',$odr[$i]);
					$builder->orderBy($temp[0],$temp[1]);
				}	
			}
			else{
				$temp = array_keys($orderBy);
				$builder->orderBy($temp[0],$orderBy[$temp[0]]);
			}
		}
			
		if( $isDistinct != "" )
			$builder->distinct();

		return $builder->get()->getResultArray();
		//echo $this->db->getLastQuery();
    }
    
    public function put_data( $table_name, $what = array() , $type='' ){

		// $this->updateArrayValues($what);

		$builder = $this->db->table($table_name);
		if( $type == 'batch' )
			$builder->insertBatch($what); // Multiple Array
        else
			$builder->insert($what);

		return $this->db->insertID();
    }
    
    public function set_data( $table_name, $what = array() , $where = array() ){
		// $this->updateArrayValues($what);
		$this->updateArrayValues($where);

		$builder = $this->db->table($table_name);
		$builder->where($where);
		$builder->update($what);

		if ($this->db->affectedRows() > 0) {
			return true; // Changes made
		} else {
			return false; // No changes made
		}
    }

	public function set_data_batch( $table_name, $data, $constraints){ // table name = str , data = array, constraints = array
		// foreach ($data as $key => $value) {
		// 	$data[$key] = $this->db->escapeString( $value );
		// }
		// $this->updateArrayValues($data);
		$builder = $this->db->table($table_name);
		$builder->updateBatch($data, $constraints);
	}
	
	public function delete_data( $table_name, $what = array() , $type='', $constraints = '' ){
		$builder = $this->db->table($table_name);
		$this->updateArrayValues($what);
		if( $type == 'batch' ){
			$builder->onConstraint($constraints);
			// $builder->where($what);
			$builder->deleteBatch($what); // Multiple Array
		}
        else
        	return $builder->delete($what);
    }

	function sum_all_results($column_name = '', $where = [], $table_name = '', $join_array = [], $group_by = '')
	{
		$db = \Config\Database::connect();
		$builder = $db->table($table_name);

		// Apply joins if provided
		if (!empty($join_array)) {
			foreach ($join_array as $join_table => $join_condition) {
				$builder->join($join_table, $join_condition);
			}
		}

		// Apply where conditions if provided
		if (!empty($where)) {
			$builder->where($where);
		}

		// Apply group by if provided
		if (!empty($group_by)) {
			$builder->groupBy($group_by);
		}

		// Select the sum of the specified column
		$builder->selectSum($column_name);

		$query = $builder->get();
		$result = $query->getRow();

		return $result ? $result->$column_name : 0;
	}


	public function count_all_results($column_name = '', $where = array(), $table_name = '', $join_array = '', $group_by = '')
	{	
		$builder = $this->db->table($table_name);
        $builder->select($column_name);
		$this->updateArrayValues($where);
        // If Where is not NULL
        if(!empty($where) && count($where) > 0 )
        {
            $builder->where($where);
        }
		if($join_array != ''){
			if(in_array('multiple',$join_array)){
				foreach($join_array['1'] as $joinArray){
					if(isset($joinArray[2])){
						$builder->join($joinArray[0], $joinArray[1],$joinArray[2]);	
					}else{
						$builder->join($joinArray[0], $joinArray[1]);
					}
					
				}
			}else{
				// print_r($join_array);die;
				if(isset($join_array[2])){
					$builder->join($join_array[0], $join_array[1], $join_array[2]);
				}else{
					
					$builder->join($join_array[0], $join_array[1]);
				}
			}
		}
		if($group_by != ""){
			$builder->groupBy($group_by);
		}

        // Return Count Column
        return $builder->countAllResults();//table_name array sub 0
	}

	function select_data($field , $table , $where = '' , $limit = '' , $join_array = '',$order='',$like = '' ,$group = '',$having = '', $where_in = '', $isDistinct = ''){

		

		$table = $this->db->table( $table );
		$table->select($field);
		
		if($where != ""){
			$this->updateArrayValues($where);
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
				$table->limit($limit['1'] , $limit['0']);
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
			$table->groupBy($group);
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
		if($where_in != ""){
			$where_in_ids = explode(',',$where_in[1]);
			$table->whereIn($where_in[0], $where_in_ids);
		}
		if( $isDistinct != "" )
			$table->distinct();
		return $table->get()->getResultArray();
	}

	function updateArrayValues(&$array) {
        // foreach ($array as &$value) {
        //     if (is_array($value)) {
        //         $this->updateArrayValues($value); // Recursively update nested arrays
        //     } else {
        //         $value = $this->db->escapeString( $value ); // Update the current value
        //     }
        // }
    }

}
?>