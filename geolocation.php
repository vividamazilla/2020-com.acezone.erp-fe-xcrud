<?php header('Content-type: text/html; charset=utf-8'); ?><!DOCTYPE html>
<html>
  <head>
    <script type="text/javascript">
    function initGeolocation() {
        if( navigator.geolocation ) {
            navigator.geolocation.getCurrentPosition( success, fail );
        }
        else {
            alert("Sorry, your browser does not support geolocation services.");
        }
     }
     function success(position) {
         document.getElementById('long').value = position.coords.longitude;
         document.getElementById('lat').value = position.coords.latitude;
         const xhttp = new XMLHttpRequest();
         xhttp.onload = function() {
            var address1 = this.responseText.split('<formatted_address>')[1].split('</formatted_address>')[0];
            document.getElementById("address").value = address1;
            var province1 = this.responseText.split('<province>')[1].split('</province>')[0];
            document.getElementById("province").value = province1;
            var district1 = this.responseText.split('<district>')[1].split('</district>')[0];
            document.getElementById("district").value = district1;
            geolocation.submit();
            // alert(1);
         }
         xhttp.open("GET", "https://restapi.amap.com/v3/geocode/regeo?output=xml&key=ff492a1ae8af43a961a0fb082ede6548&radius=1000&extensions=all&location=" + position.coords.longitude + "," + position.coords.latitude);
         xhttp.send();
         // window.location.href = "<?php print $_REQUEST['redirect']; ?>";
         // geolocation.submit();
     }
     function fail() {
        // Could not obtain location
     }
   </script>
 </head>

<body onLoad="initGeolocation();">
  正在獲取您的地理位置...
  <form name="geolocation" method="POST" action="<?php print $_REQUEST['redirect']; ?>" style="display: none;">
     <input type="text" name="longitude" id="long" value="" />
     <input type="text" name="latitude" id="lat" value="" />
     <input type="text" name="address" id="address" value="" />
     <input type="text" name="province" id="province" value="" />
     <input type="text" name="district" id="district" value="" />
  </form>
</body>
</html>
