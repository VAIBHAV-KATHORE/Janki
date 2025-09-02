function data() {
    var a = document.getElementById("fname").value;
    var b = document.getElementById("phone").value;
    var c = document.getElementById("email").value;
    var d = document.getElementById("msg").value;

    if (a == "" || b == "" || c == "" || d == "")
     {
      alert("All Fields are Mandatory");
      return false;
    }
    else if(b.length<10||b.length>10)
    {
      alert("Number Should Be 10 Digit's ! Please Enter valid Naumber");
      return false;
    }
    else if(isNaN(b))
    {
      alert("Only Number's are Allowed ! Please Enter valid Naumber");
      return false;
    }
     else 
     {
       true;
     }
  }
