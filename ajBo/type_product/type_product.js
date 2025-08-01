angular.module("ajboapp",[])
.controller("type_product_ctrl",['$scope','$http',
function($scope,$http){


$scope.senddata = function(){
    $http(
        {
            method: 'post' ,
            url:'type_product_insert_prg.php', 
            data: $scope.f , 
            headers: {"Content-Type": "application/x-www-form-urlencoded" }
        }
    ).then(
        function(A)
        {
        var myModal = new bootstrap.Modal(document.getElementById('staticBackdrop'), {
            keyboard: false
        });
        if(A.data == 1){
            $scope.bobo = "บันทึกสำเร็จ";
        }else{
            $scope.bobo = "เวออออออ ไม่เก่งเลย";
        }  
        myModal.show(); 
        $scope.getdata();
        } , 
        function(B){}
    );
}

$scope.getdata = function(){
    $http(
        {
            method: 'post' ,
            url:'type_product_select_prg.php', 
            data: $scope.f , 
            headers: {"Content-Type": "application/x-www-form-urlencoded" }
        }
    ).then(
        function(A){
            $scope.alltype = A.data;
        },
        function(A){}
    );
}

$scope.zzzzzzzzzzz = function(will_be_deleted){
  $http({
    method:'post' ,
    url:"type_product_delete_prg.php",
    data: {pn : will_be_deleted}, 
    headers:{"Content_Type":"application/x-www-form-urlencoded"}

  }).then(
    function(A){
       
      var myModal = new bootstrap.Modal(document.getElementById('staticBackdrop'), {
        keyboard: false
      });
      if(A.data == 1){
        $scope.bobo = "ลบสำเร็จ";
      }else{
        $scope.bobo = "ลบไม่สำเร็จ";
      }
      myModal.show();
      $scope.getdata();
    },

    function(B){

    }
  );
}

}]);
