angular.module("ajBoApp",[])
.controller("type_product_ctrl",['$scope','$http',
function($scope,$http){


$scope.senddata = function(){
    $http(
        {
            method: 'post' ,
            url:'orderdetail_insert_prg.php', 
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
            $scope.bobo = "บันทึกไม่สำเร็จ";
        }  
        myModal.show();
        } , 
        function(B){}
    );
}

$scope.getdata = function(){
    $http(
        {
            method: 'post' ,
            url:'orderdetail_select_prg.php', 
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
    url:"orderdetail_delete.php",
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



