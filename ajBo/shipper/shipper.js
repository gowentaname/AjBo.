angular.module("ajBoApp",[])
.controller("type_product_ctrl",['$scope','$http',
function($scope,$http){


$scope.senddata = function(){
    $http(
        {
            method: 'post' ,
            url:'shipper_insert_prg.php', 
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
            $scope.bobo = "Successfully saved!!";
        }else{
            $scope.bobo = "Failed to save";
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
            url:'shipper_select_prg.php', 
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
    url:"shipper_delete.php",
    data: {pn : will_be_deleted}, 
    headers:{"Content_Type":"application/x-www-form-urlencoded"}

  }).then(
    function(A){
       
      var myModal = new bootstrap.Modal(document.getElementById('staticBackdrop'), {
        keyboard: false
      });
      if(A.data == 1){
        $scope.bobo = "Successfully deteted!!";
      }else{
        $scope.bobo = "Failed to delete";
      }
     myModal.show();
      $scope.getdata();
    },

    function(B){

    }
  );
}

$scope.update = function(will_be_deleted){
  $http({
    method:'post' ,
    url:"shipper_select_prg.php",
    data: {pn : will_be_deleted}, 
    headers:{"Content_Type":"application/x-www-form-urlencoded"}

  }).then(
    function(A){
      $scope.need2update = A.data[0];
      var updateModal = new bootstrap.Modal(document.getElementById('staticBackdrop'), {
        keyboard: false
      });
      updateModal.show();
    },

    function(A){}
  );
}

}]);



