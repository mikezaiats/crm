let map,marker;
let inputLat = document.querySelector("#lat");
let inputLng = document.querySelector("#lng");
function initMap() {
    let latVal = parseFloat(inputLat.value);
    let lngVal = parseFloat(inputLng.value);
    if(latVal == 0 && lngVal == 0 || ( isNaN(latVal) && isNaN(lngVal))){
        latVal = 31.968385519564386;
        lngVal = 35.899050030990004;
    }
    //console.log(latVal,lngVal);

    let defaultPosition = { lat: latVal, lng: lngVal };
    let mapDoc = document.getElementById("map");
    mapDoc.style.width = "100%";
    mapDoc.style.height = "500px";
    map = new google.maps.Map(mapDoc, {
        center: defaultPosition,
        zoom: 16,
        mapTypeControl: false,

    });

    marker = new google.maps.Marker({
        position: defaultPosition,
        map: map,
        draggable: true
    });



    map.addListener("center_changed",changeMarkerPosition);
    map.addListener("zoom_change",changeMarkerPosition);
    marker.addListener("dragend",setPositionToInputs)

    setPlaceApi(map, marker)

}

function changeMarkerPosition(){
    let latlng = map.getCenter();
    marker.setPosition(latlng);
    setPositionToInputs();
}

function setPositionToInputs(){
    inputLat.value = marker.getPosition().lat();
    inputLng.value = marker.getPosition().lng();
}



function getAddressByReverseGeocoding(lat,lng){
    var latlng = new google.maps.LatLng(lat, lng);
    var geocoder = new google.maps.Geocoder();
    geocoder.geocode({ 'latLng': latlng }, function (results, status) {
        if (status !== google.maps.GeocoderStatus.OK) {
            alert(status);
        }
        if (status == google.maps.GeocoderStatus.OK) {
            console.log(results);
        }
    });
}

setPlaceApi = (map, marker) => {
    const card = document.getElementById("map-search-card");
    const input = document.getElementById("map-search-input");

    const options = {
        fields: ["formatted_address", "geometry", "name"],
        strictBounds: false,
        types: ["establishment"],
    };

    map.controls[google.maps.ControlPosition.TOP_LEFT].push(card);

    console.log(google.maps)
    const autocomplete = new google.maps.places.Autocomplete(input)
    autocomplete.bindTo("bounds", map);


    const infowindow = new google.maps.InfoWindow();
    const infowindowContent = document.getElementById(
        "infowindow-content"
    );

    infowindow.setContent(infowindowContent);


    autocomplete.addListener("place_changed", () => {
        const place = autocomplete.getPlace();
        console.log(place.geometry)
        if (!place.geometry){
            return;
        }
        map.setCenter(place.geometry.location);
        map.setZoom(17);

    });
}

$(".static-map__btn").on("click", function (){
    console.log($(this).data("coordinates"))
    const StaticMapComponent = $("#static-map-model")
    addStaticMap($(this).data("coordinates"))
    StaticMapComponent.modal("show")
})

function addStaticMap(coordinates){
    let map = new google.maps.Map(document.getElementById('static-map'), {
        zoom: 12,
        center: {
            lat: parseFloat(coordinates[0].latitude),
            lng: parseFloat(coordinates[0].longitude),
        },
    });

    for (const coordinate of coordinates){
        new google.maps.Marker({
            position: {
                lat: parseFloat(coordinate.latitude),
                lng: parseFloat(coordinate.longitude),
            },
            map: map,
            title: coordinate.label
        });
    }
}

$(window).keydown(function(event){
    if(event.keyCode == 13) {
        console.log("s")
        event.preventDefault();
        return false;
    }
});
