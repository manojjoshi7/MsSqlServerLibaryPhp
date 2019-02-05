<?php
class querySchema
{
	   private const _serverName='16D-MJOSHI\SQLEXPRESS';
       private const _dbName='test';
       private const _userName='test';
 	   private const _userPassword='123';
	   private const _driverName='MsSql';
	   private $_connection;
	   private $_query="Select ";
	   private $_addComma=false;
	   private $_parameters=[];
	   private $_bindParameters=[];
	   private $_isWhere=false;
	   private $_customObject;
	   private $_stmt;
	  function __construct()
	  {
        try 
        {
           $this->_connection =new PDO("sqlsrv:server=".self::_serverName.";Database=".self::_dbName."", self::_userName, self::_userPassword);  
           $this->_connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		   
        }
        catch(PDOException $e)
        {
           echo "Connection failed: " . $e->getMessage();
	       die;
        }
		
		
	}
	 function __destruct()
	 {
		 $this->_connection= null;
		 
	 }
	 public function __select(array $_selectField)
	 {
		  $_count=0;
		  $_maxSize=sizeof($_selectField);
		  foreach($_selectField as $_columnName=>$_alias)
		  {
			  $_count++;
			  
			  $this->_query.=($_count==$_maxSize?"{$_columnName} as {$_alias}":"{$_columnName} as {$_alias},");
		  }
		  $this->_addComma=true;
		  return $this;	 
	 }
	 public function __table(string $_tableName)
	 {
		  $this->_query.=" from {$_tableName}";
	      return $this;	 
	 }
	
	 public function __where(array $_fieldInfo)
	 {
		 
		   $_conditions=[];
		   $_isAnd=false;
		  foreach($_fieldInfo as $_value)
		  {
			  $_columnName=$_value[0];
			  switch(trim($_value[2]))
			  {
				  
				  case 'equal':
				  $this->_query.=(($_isAnd)?" And {$_columnName}=?":" WHERE {$_columnName}=?");
				  $this->_parameters[]=$_value[1]; 
                  $_isAnd=true;				  
                  break;
				  case 'lessThen':
				  $this->_query.=(($_isAnd)?" And {$_columnName}<?":" WHERE {$_columnName}<?");
				  $this->_parameters[]=$_value[1];
                  $_isAnd=true;				   				  
				  break;
				  case 'graterThen':
				  $this->_query.=(($_isAnd)?" And {$_columnName}>?":" WHERE {$_columnName}>?");
				  $this->_parameters[]=$_value[1];
				  $_isAnd=true;				  
				  break;
                  case 'lessThenEqual': 				  
                  $this->_query.=(($_isAnd)?" And {$_columnName}<=?":" WHERE {$_columnName}<=?");
				  $this->_parameters[]=$_value[1];
				  $_isAnd=true;				  
				  break;
				  case 'graterThenEqual':
				  $this->_query.=(($_isAnd)?" And {$_columnName}>=?":" WHERE {$_columnName}>=?");
				  $this->_parameters[]=$_value[1];
                  $_isAnd=true;				  
				  break;
			  }
			  
			 
		  }
		  
		  $this->_isWhere=true;
		  return $this;
	 }
	 public function __in(string $_fieldName, array $_fieldValue )
	 {
		 $this->_query.=($this->_isWhere)?" AND {$_fieldName} IN (".implode(',',$_fieldValue).")" :" WHERE {$_fieldName} IN (".implode(',',$_fieldValue).")";
		 return $this;
	 }
	 public function __or(array $_fieldInfo)
	 {
          $_isAnd=false;
		  foreach($_fieldInfo as $_value)
		  {
			  
			   $_columnName=$_value[0];
                switch(trim($_value[2]))
			    {
				  case 'equal':
				  $this->_query.=(($_isAnd)?" AND {$_columnName}=?":" OR {$_columnName}=?");
			      $this->_parameters[]=$_value[1];  
				  $_isAnd=true;
				  break;
				  case 'lessThen':
				  $this->_query.=(($_isAnd)?" AND {$_columnName}<?":" OR {$_columnName}<?");
				  $this->_parameters[]=$_value[0];  
				  $_isAnd=true;
				  break;
				  case 'graterThen':
				  $this->_query.=(($_isAnd)?" AND {$_columnName}>?":" OR {$_columnName}>?");
				  $this->_parameters[]=$_value[0];
				  $_isAnd=true;
				  break;
                  case 'lessThenEqual': 				  
				  $this->_query.=(($_isAnd)?" AND {$_columnName}<=?":" OR {$_columnName}<=?");
			      $this->_parameters[]=$_value[0];
				  $_isAnd=true;
				  break;
				  case 'graterThenEqual':
				  $this->_query.=(($_isAnd)?" AND {$_columnName}>=?":" OR {$_columnName}>=?");
			      $this->_parameters[]=$_value[0];
				  $_isAnd=true;
				  break;
			  }

		  }
		 
		 return $this;
	 }
	 
	 public function __like(array $_condition)
	 {
		  $_conditions=[];
		  foreach($_condition as $_columnName=>$_value)
		  {
			  $_conditions[]="{$_columnName} Like ?"; 
			  $this->_parameters[]=$_value;
		  }
		  $this->_query.=(($this->_isWhere)? " AND ".implode(" AND ", $_conditions):" WHERE ".implode(" AND ", $_conditions));
		  $this->_isWhere=true;
		  return $this;
		 
	 }
	  public function __orLike(array $_condition)
	 {
          
		  $_conditions=[];
		  foreach($_condition as $_columnName=>$_value)
		  {
			  $_conditions[]="{$_columnName} Like ?"; 
			  
			  $this->_parameters[]=$_value;
			 
		  }
		 $this->_query.=" OR (".implode(" AND ", $_conditions).")"; 
		 return $this;
	 }
	 public function __notLike(array $_condition)
	 {
		   $_conditions=[];
		  foreach($_condition as $_columnName=>$_value)
		  {
			  $_conditions[]="{$_columnName} Not Like ?"; 
			  $this->_parameters[]=$_value;
		  }
		  $this->_query.=(($this->_isWhere)? " AND ".implode(" AND ", $_conditions):" WHERE ".implode(" AND ", $_conditions));
		  $this->_isWhere=true;
		  return $this;
		 
	 }
	 public function __join(string $_tableName,string $_joinType,array $_condition)
	 {
		 switch(trim($_joinType))
		 {
			case 'innerJoin':
			$this->_query.=" INNER JOIN {$_tableName} on ({$_condition[0]}={$_condition[1]})";
            break;
            case 'leftJoin':
            $this->_query.=" LEFT JOIN {$_tableName} on ({$_condition[0]}={$_condition[1]})";			
			break;
            case 'rightJoin':
			$this->_query.=" RIGHT JOIN {$_tableName} on ({$_condition[0]}={$_condition[1]})";			
            break;			
		 }
		 
		 return $this;
	 }
	 public function __orderBy(array $_fieldNameWithOrder)
	 {
		 $_orderCondition='';
		 foreach($_fieldNameWithOrder as $_columnName=>$_order)
		 {
			 $_orderCondition.=empty($_orderCondition)?" Order By {$_columnName} {$_order}":",{$_columnName} {$_order}";
		 }
		 $this->_query.=$_orderCondition;
		 return $this;  
	 }
	 public function __groupBY(array $_fieldName)
	 {
		 $this->_query.=" Group By ".implode(",",$_fieldName);
		 
		 return $this;
	 }
	 public function __having(array $_fieldInfo)
	 {
		 
		  $_isAnd=false;
		  foreach($_fieldInfo as $_value)
		  {
			  
			    $_columnName=$_value[0];
			 
                switch(trim($_value[2]))
			    {
				  case 'equal':
				  $this->_query.=(($_isAnd)?" And {$_columnName}=?":" HAVING {$_columnName}=?");
				  $this->_parameters[]=$_value[1]; 
                  $_isAnd=true;				  
				  break;
				  case 'lessThen':
				  $this->_query.=(($_isAnd)?" And {$_columnName}<?":" HAVING {$_columnName}<?");
				  $this->_parameters[]=$_value[1];  
				  $_isAnd=true;
				  break;
				  case 'graterThen':
				  $this->_query.=(($_isAnd)?" And {$_columnName}>?":" HAVING {$_columnName}>?");
			      $this->_parameters[]=$_value[1];
				  $_isAnd=true;
				  break;
                  case 'lessThenEqual': 				  
				  $this->_query.=(($_isAnd)?" And {$_columnName}<=?":" HAVING {$_columnName}<=?");
			      $this->_parameters[]=$_value[1];
				  $_isAnd=true;
				  break;
				  case 'graterThenEqual':
				  $this->_query.=(($_isAnd)?" And {$_columnName}>=?":" HAVING {$_columnName}>=?");
			      $this->_parameters[]=$_value[1];
				  $_isAnd=true;
				  break;
			   }
			   
		  }  
		  
			  
			  
		      return $this;
		 
	 }
	 public function __max(string $_fieldName,string $_alias)
	 {
		 $this->_query=(($this->_addComma)?$this->_query.",":$this->_query);
		 $this->_query.=" MAX({$_fieldName}) as {$_alias}";
		 $this->_addComma=true;
		 return $this;
	 }
	 public function __min(string $_fieldName,string $_alias)
	 {
		 $this->_query=(($this->_addComma)?$this->_query.",":$this->_query);
		 $this->_addComma=true;
		 $this->_query.=" MIN({$_fieldName}) as {$_alias}";
		
		 return $this;
	 }
	 public function __avg(string $_fieldName,string $_alias)
	 {
		 $this->_query=(($this->_addComma)?$this->_query.",":$this->_query);
		 $this->_addComma=true;
		 $this->_query.=" AVG({$_fieldName}) as {$_alias}";
		 return $this;
		 
	 }
	 public function __len(string $_fieldName,string $_alias)
	 {
		 $this->_query=(($this->_addComma)?$this->_query.",":$this->_query);
		 $this->_addComma=true;
		 $this->_query.="LEN({$_fieldName}) as {$_alias}";
		 return $this;
	 }
	 public function __concat(array $_fieldNameArrayFormat,string $_alias)
	 {
		 $this->_query=(($this->_addComma)?$this->_query.",":$this->_query);
		 $this->_addComma=true;
		 $this->_query.=implode(" + ' ' +", $_fieldNameArrayFormat)." AS {$_alias}";
		 return $this;
	 }
	 public function __getDate(string $_alias)
	 {
		 $this->_query=(($this->_addComma)?$this->_query.",":$this->_query);
		 $this->_addComma=true;
		 $this->_query.="GETDATE() As {$_alias}";
		 return $this;
	 }
	 
     public function __charIndex(string $_fieldName,string $_searchChar,string $_alias)
	 {
		 $this->_query=(($this->_addComma)?$this->_query.",":$this->_query);
		 $this->_addComma=true;
		 $this->_query.="CHARINDEX({$_searchChar},{$_fieldName}) as {$_alias}";
		 return $this;
	 }
     public function __convert(string $_dataType,string $_fieldName,string $_alias)
	 {
		 $this->_query=(($this->_addComma)?$this->_query.",":$this->_query);
		 $this->_addComma=true;
		 $this->_query.="CONVERT({$_dataType},{$_fieldName}) As {$_alias}";
		 return $this;
	 }
     public function __iIIF(string $_conditionStatment,string $_alias)
     {
		 $this->_query=(($this->_addComma)?$this->_query.",":$this->_query);
		 $this->_addComma=true;
		 $this->_query.="IIF({$_conditionStatment}) As {$_alias}";
		 return $this;
	 }
     public function __DateAdd(string $_interval,int $_number,string $_date,string $_alias)
	 {
         $this->_query=(($this->_addComma)?$this->_query.",":$this->_query);
		 $this->_addComma=true;
		 $this->_query.="DATEADD({$_interval}, {$_number}, {$_date}) AS {$_alias}";
		 return $this;
	 }	 
	 public function __insert(string $_tableName,array $_fieldNameWithValue)
	 {
		  $_keys=  array_keys($_fieldNameWithValue);
		 
		  $_tableFields=implode(',',$_keys);
		  $_insertField=[];
		 
		  foreach($_keys as $_fieldName)
		  {
			$_insertField[]= ':'.$_fieldName;
		  }
		 
		  $_inserParameter=implode(',',$_insertField);
		  $_query="Insert Into {$_tableName}({$_tableFields})VALUES({$_inserParameter})";
		  
		  
		  
		  try 
          {
			  
		      $this->_stmt = $this->_connection->prepare($_query);
		      $this->_stmt->execute($_fieldNameWithValue);
			
		  }catch(PDOException $e)
		  {
			  echo "Connection failed: " . $e->getMessage();
	          die; 
			  
		  }
		 return $this;
	 }
	 public function __update(string $_tableName,array $_fieldNameWithValue)
	 {
		    
		  $_updateField=[];
		  
		  foreach($_fieldNameWithValue as $_fieldName=>$_fieldValue)
		  {
			   $_updateField[]= "{$_fieldName}=?";
			   $this->_parameters[]=$_fieldValue;
		  }
		  
		  $_updateParameter=implode(',',$_updateField);
		  
		  $this->_query="UPDATE {$_tableName} SET {$_updateParameter}";
		  
		  return $this;
		 
	 }
	 public function __delete($_tableName)
	 {
		  $this->_query="DELETE FROM  {$_tableName} ";
		  return $this;
	 }
	  
	  //*** Must note that for limit in Ms sql server use offset in 2012 
	 //**** OFFSET must be used with an ORDER BY clause 
	 //***** So first use __orderBy(array $_fieldNameWithOrder) function.
	 
	 public function __limit(array $_limit)
	 {
		 switch(self::_driverName)
		 {
			 case 'MsSql':
			 $this->_query.=" OFFSET {$_limit[0]} ROWS FETCH NEXT {$_limit[1]} ROWS ONLY";
			 break;
			 case 'Mysql':
			 $this->_query.=" limit {$_limit[0]},{$_limit[1]}";
			 break;
			 
		 }
		 return $this; 
	 }
	 public function __top(string $_number)
	 {
		  $this->_query=str_replace("Select ","Select TOP {$_number} ",$this->_query);
		  return $this; 
	 }
	 public function __customQuery($_query,$_parameters=[])
	 {
		 try
		 {
		    $this->_customObject = $this->_connection->prepare($_query);
		    $this->_customObject->execute($_parameters);
			
		  }
		 catch(PDOException $e)
		 {
			echo "Connection failed: " . $e->getMessage();
	        die; 
		 }
        return $this;
	 }
	 public function __getResult()
	 {
		 
		$data= $this->_customObject->fetchAll();
		 
		return $data;
	 }
	 public function __result()
	 {
		try 
         {
			 
		    $this->_stmt = $this->_connection->prepare($this->_query);
            $this->_stmt->execute($this->_parameters);
			$_result=$this->_stmt->fetchAll();
		    
			return $_result;
		 }
         catch(PDOException $e)
		 {
			echo "Connection failed: " . $e->getMessage();
	        die; 
			 
		 }		 
     }
	 public function __execute()
	 {
		 
		 try 
         {
			 
           $this->_stmt = $this->_connection->prepare($this->_query);
           $this->_stmt->execute($this->_parameters);
         }
         catch(PDOException $e)
		 {
			echo "Connection failed: " . $e->getMessage();
	        die; 
			 
		 }		
		 
		 
	 
	 }
	 public function __queryInfo()
	 {
		 $this->_stmt->debugDumpParams(); 
		 
	 }
	 

	
	
	
}
   



?>   