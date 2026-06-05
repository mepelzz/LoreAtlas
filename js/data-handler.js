let locationData = {};
let locationDataReady = false;

fetch('get_locations.php', { credentials: 'same-origin' })
    .then(response => {
        if (!response.ok) throw new Error('Gagal fetch get_locations.php');
        return response.json();
    })
    .then(data => {
        locationData = data;
        locationDataReady = true;
    })
    .catch(error => console.error('Error memuat lokasi dari database:', error));

function getLocationData(id) {
    if (!id) return null;
    return locationData[id] || null;
}
