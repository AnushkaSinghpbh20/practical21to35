<?php
$arr=["roll_no"=>1,"age"=>20];
$key="age";
if(array_key_exists($key,$students)){
    echo "This key exists";
}
else{
    echo "Does not exists";
}