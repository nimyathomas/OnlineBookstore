<?php 
function get_all_author($con){
    $sql="SELECT * FROM author";
    $stmt=$con->prepare($sql);
    $stmt->execute();

    if($stmt->rowCount()>0){
        $author=$stmt->fetchAll();
        
    }else{
        $author=0;
    }
    return $author;

}