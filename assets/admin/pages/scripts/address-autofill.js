google.maps.event.addDomListener(window, 'load', function() {
    var places = new google.maps.places.Autocomplete(document
            .getElementById('address'),{  types: ['address'] });
    google.maps.event.addListener(places, 'place_changed', function() {
        var place = places.getPlace();
        var  value = place.formatted_address.split(",");
        if(place.name == value[0]){
            document.getElementById("address").value = place.formatted_address;    
        }else{
            document.getElementById("address").value = place.name+', '+place.formatted_address;
        }
        document.getElementById("city").value = '';
        document.getElementById("state").value = '';
        document.getElementById("country").value = '';
        var zipcodeElement = document.getElementById("zipcode");
        if(zipcodeElement){
            zipcodeElement.value = '';
        }
        document.getElementById("latitude").value = '';
        document.getElementById("longitude").value = '';
        $.each(place.address_components, function( index, value ) {
            $.each(value.types, function( index, types ) {
                /*if(types == 'administrative_area_level_2'){
                   document.getElementById("city").value = value.long_name;
                }*/
                if(types == 'locality'){
                   document.getElementById("city").value = value.long_name;
                }
                if(types == 'administrative_area_level_1'){
                   document.getElementById("state").value = value.long_name;
                }
                if(types == 'country'){
                   document.getElementById("country").value = value.long_name;
                }
                if(types == 'postal_code'){
                    if(zipcodeElement){
                        zipcodeElement.value = value.long_name;
                    }
                }
            });
        });
        document.getElementById("latitude").value = place.geometry.location.lat();
        document.getElementById("longitude").value = place.geometry.location.lng();
    });
});