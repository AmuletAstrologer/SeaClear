
import Alpine from 'alpinejs';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

// CARTO API KEY
const cartoKey = import.meta.env.VITE_CARTO_API_KEY;

// PROJECT MAP COMPONENT
Alpine.data('projectMap', () => ({

    // MAP
    map: null,
    markers: [],

    locationPickerMarker: null,
    locationPickerControl: null,

    // MODALS
    modalOpen: false,
    addProjectModalOpen: false,
    selectedProject: null,

    // FILTER
    filterStatus: 'All',

    // PROJECT MOCK DATA
    projects: [
        {
            location: 'Stockholm, Sweden',
            year: '2026',
            title: 'Sweden Ocean Cleanup',
            description: 'During the summer of 2026, SeaClear carried out an ocean cleanup operation near Stockholm.',
            result: '3,000 tons of waste removed from the water.',
            status: 'Completed',
            coordinates: [59.3293, 18.0686]
        },

        {
            location: 'England',
            year: '2026',
            title: 'England Coastal Cleanup',
            description: 'SeaClear worked along the English coastline to remove marine debris and protect local marine habitats.',
            result: 'Mock result: 1,500 tons of waste collected.',
            status: 'Completed',
            coordinates: [51.5074, -0.1278]
        },

        {
            location: 'Amsterdam, Netherlands',
            year: '2026',
            title: 'Amsterdam Water Cleanup',
            description: 'SeaClear focused on removing waste from waterways around Amsterdam, helping keep local waters clean.',
            result: 'Mock result: 800 tons of waste collected.',
            status: 'Completed',
            coordinates: [52.3676, 4.9041]
        }
    ],

    // NEW PROJECT FORM
    newProject: {
        title: '',
        location: '',
        year: new Date().getFullYear(),
        status: 'Completed',
        description: '',
        result: '',
        latitude: '',
        longitude: ''
    },

    editProjectModalOpen: false,

    editProjectData: {
        title: '',
        location: '',
        year: '',
        status: 'Completed',
        description: '',
        result: '',
        latitude: '',
        longitude: ''
    },


// ADD CUSTOM LOCATION PICKER CONTROL
    addLocationPickerControl() {

        const LocationPicker = L.Control.extend({

            options: {
                position: 'topleft'
            },

            onAdd: (map) => {

                const container = L.DomUtil.create(
                    'div',
                    'leaflet-bar seaclear-location-control'
                );

                const button = L.DomUtil.create(
                    'button',
                    'seaclear-location-button',
                    container
                );

                button.type = 'button';
                button.draggable = true;
                button.title = 'Drag onto the map to select a location';
                button.setAttribute(
                    'aria-label',
                    'Drag diver to select a project location'
                );

                button.innerHTML = '🤿';

                // Prevent clicks on the control from moving the map.
                L.DomEvent.disableClickPropagation(container);
                L.DomEvent.disableScrollPropagation(container);

                // START DRAGGING
                L.DomEvent.on(button, 'dragstart', (event) => {

                    event.dataTransfer.setData(
                        'text/plain',
                        'seaclear-location'
                    );

                    event.dataTransfer.effectAllowed = 'copy';

                });

                return container;
            }
        });

        // ADD CONTROL TO MAP
        this.locationPickerControl = new LocationPicker();
        this.locationPickerControl.addTo(this.map);

        // ALLOW DROPPING ON THE MAP
        const mapElement = this.map.getContainer();

        L.DomEvent.on(mapElement, 'dragover', (event) => {
            event.preventDefault();
            event.dataTransfer.dropEffect = 'copy';
        });

        // HANDLE DROP
        L.DomEvent.on(mapElement, 'drop', async (event) => {

            event.preventDefault();

            // Only accept the diver control
            if (event.dataTransfer.getData('text/plain') !== 'seaclear-location') {
                return;
            }

            // GET COORDINATES FROM DROP POSITION
            const point = this.map.mouseEventToContainerPoint(event);
            const coordinates = this.map.containerPointToLatLng(point);

            // FILL IN COORDINATES
            this.newProject.latitude = coordinates.lat.toFixed(6);
            this.newProject.longitude = coordinates.lng.toFixed(6);

            // UPDATE MARKER
            this.updateLocationMarker(
                coordinates.lat,
                coordinates.lng
            );

            // LOOK UP LOCATION NAME
            await this.updateLocationFromCoordinates();

            // OPEN ADD PROJECT FORM
            this.addProjectModalOpen = true;
        });

    },



    // INITIALIZE MAP
    initMap(element) {

        const worldBounds = L.latLngBounds(
            [-85.05112878, -180],
            [85.05112878, 180]
        );

        this.map = L.map(element, {
            center: [50, 10],
            zoom: 4,
            minZoom: 3,
            maxZoom: 19,
            scrollWheelZoom: true,
            maxBounds: worldBounds,
            maxBoundsViscosity: 1
        });

        // CARTO DARK MAP
        L.tileLayer(
            `https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png?key=${cartoKey}`,
            {
                attribution: '&copy; OpenStreetMap contributors &copy; CARTO',
                minZoom: 3,
                maxZoom: 19,
                noWrap: true,
                bounds: worldBounds
            }
        ).addTo(this.map);

        // LOAD SAVED PROJECTS FIRST
        this.loadProjects();

        // ADD PROJECT MARKERS
        this.projects.forEach(project => {
            this.addProjectMarker(project);
        });

        // UPDATE MARKERS WHEN ZOOMING
        this.map.on('zoomend', () => {
            this.updateMarkerSizes();
        });

        // ADD LOCATION PICKER CONTROL
        this.addLocationPickerControl();

    },


    // LOCATION NAME -> COORDINATES
    async updateCoordinatesFromLocation() {

        const location = this.newProject.location.trim();

        if (!location) return;

        try {
            const params = new URLSearchParams({
                q: location,
                format: 'jsonv2',
                limit: '1'
            });

            const response = await fetch(
                `https://nominatim.openstreetmap.org/search?${params}`
            );

            if (!response.ok) {
                throw new Error('Location search failed.');
            }

            const results = await response.json();

            if (results.length === 0) {
                alert('Location not found. Please try another name.');
                return;
            }

            const result = results[0];

            const latitude = Number(result.lat);
            const longitude = Number(result.lon);

            this.newProject.latitude = latitude.toFixed(6);
            this.newProject.longitude = longitude.toFixed(6);

            this.updateLocationMarker(latitude, longitude);

            this.map.flyTo([latitude, longitude], 6, {
                duration: 1.2
            });

        } catch (error) {
            console.error('Geocoding error:', error);
            alert('Could not find this location.');
        }
    },

 // COORDINATES -> LOCATION NAME
    async updateLocationFromCoordinates() {

        const latitude = Number(this.newProject.latitude);
        const longitude = Number(this.newProject.longitude);

        if (
            !Number.isFinite(latitude) ||
            !Number.isFinite(longitude) ||
            latitude < -90 ||
            latitude > 90 ||
            longitude < -180 ||
            longitude > 180
        ) {
            return;
        }

        try {
            const params = new URLSearchParams({
                lat: latitude,
                lon: longitude,
                format: 'jsonv2'
            });

            const response = await fetch(
                `https://nominatim.openstreetmap.org/reverse?${params}`
            );

            if (!response.ok) {
                throw new Error('Reverse geocoding failed.');
            }

            const result = await response.json();
            const address = result.address || {};

            const place =
                address.city ||
                address.town ||
                address.village ||
                address.municipality ||
                address.county ||
                address.state;

            const country = address.country;

            this.newProject.location =
                [place, country].filter(Boolean).join(', ') ||
                result.display_name ||
                '';

            this.updateLocationMarker(latitude, longitude);

        } catch (error) {
            console.error('Reverse geocoding error:', error);
            alert('Could not find a location for these coordinates.');
        }
    },


// UPDATE TEMPORARY MAP MARKER
    updateLocationMarker(latitude, longitude) {

        const coordinates = [latitude, longitude];

        if (this.locationPickerMarker) {

            this.locationPickerMarker.setLatLng(coordinates);

        } else {

            this.locationPickerMarker = L.circleMarker(coordinates, {
                radius: 11,
                color: '#a5f3fc',
                weight: 3,
                fillColor: '#06b6d4',
                fillOpacity: 0.8
            }).addTo(this.map);

            this.locationPickerMarker.bindTooltip(
                'Selected project location'
            );
        }
    },


    // CALCULATE MARKER SIZE
    markerRadius() {

        const zoom = this.map.getZoom();

        return Math.max(
            3,
            Math.min(9, 9 * Math.pow(2, (zoom - 4) * 0.35))
        );

    },


// CREATE PROJECT MARKER
    addProjectMarker(project) {

        const radius = this.markerRadius();

        const marker = L.circleMarker(project.coordinates, {
            radius: radius,
            color: '#a5f3fc',
            weight: 2,
            fillColor: '#06b6d4',
            fillOpacity: 1
        }).addTo(this.map);

        marker.bindTooltip(project.location);

        // HOVER EFFECT
        marker.on('mouseover', () => {

            marker.setStyle({
                radius: Math.min(this.markerRadius() + 3, 12),
                fillColor: '#22d3ee',
                weight: 3
            });

        });

        marker.on('mouseout', () => {

            marker.setStyle({
                radius: this.markerRadius(),
                fillColor: '#06b6d4',
                weight: 2
            });

        });

        // CLICK MARKER TO OPEN PROJECT
        marker.on('click', () => {
            this.openProject(project);
        });

        // CONNECT MARKER TO ITS PROJECT
        marker.project = project;

        this.markers.push(marker);

        return marker;

    },


    // UPDATE MARKER SIZES WHEN ZOOMING
    updateMarkerSizes() {

        const radius = this.markerRadius();

        this.markers.forEach(marker => {

            marker.setStyle({
                radius: radius
            });

        });

    },

    // MOVE MAP TO PROJECT WITHOUT OPENING MODAL
    flyToProject(project) {

        this.map.flyTo(
            project.coordinates,
            Math.max(this.map.getZoom(), 6),
            { duration: 1.2 }
        );

    },

    // OPEN PROJECT DETAILS MODAL
    openProject(project) {

        this.selectedProject = project;
        this.modalOpen = true;

    },

    // FILTER PROJECTS
    filteredProjects() {

        if (this.filterStatus === 'All') {
            return this.projects;
        }

        return this.projects.filter(project =>
            project.status === this.filterStatus
        );

    },

    loadProjects() {
        const savedProjects = localStorage.getItem('seaClearProjects');

        if (savedProjects) {
            this.projects = JSON.parse(savedProjects);
        } else {
            localStorage.setItem(
                'seaClearProjects',
                JSON.stringify(this.projects)
            );
        }
    },

    saveProjects() {
        localStorage.setItem(
            'seaClearProjects',
            JSON.stringify(this.projects)
        );
    },

    // OPEN EDIT PROJECT MODAL
    openEditProject() {

        const project = this.selectedProject;

        if (!project) return;

        this.editProjectData = {
            title: project.title,
            location: project.location,
            year: project.year,
            status: project.status,
            description: project.description,
            result: project.result,
            latitude: project.coordinates[0],
            longitude: project.coordinates[1]
        };

        this.editProjectModalOpen = true;

    },


    // UPDATE EDIT PROJECT COORDINATES FROM LOCATION NAME
    async updateEditCoordinatesFromLocation() {

        const location = this.editProjectData.location.trim();

        if (!location) {
            alert('Please enter a location.');
            return false;
        }

        try {

            const params = new URLSearchParams({
                q: location,
                format: 'jsonv2',
                limit: '1'
            });

            const response = await fetch(
                `https://nominatim.openstreetmap.org/search?${params}`
            );

            if (!response.ok) {
                throw new Error('Location search failed.');
            }

            const results = await response.json();

            if (results.length === 0) {
                alert('Location not found. Please try another name.');
                return false;
            }

            const result = results[0];

            // UPDATE EDIT FORM COORDINATES
            this.editProjectData.latitude = Number(result.lat).toFixed(6);
            this.editProjectData.longitude = Number(result.lon).toFixed(6);

            return true;

        } catch (error) {

            console.error('Geocoding error:', error);
            alert('Could not find this location.');

            return false;
        }

    },


// SAVE PROJECT EDITS
    async saveProjectEdits() {

        // FIND COORDINATES USING THE LOCATION NAME
        const locationFound = await this.updateEditCoordinatesFromLocation();

        if (!locationFound) return;

        const latitude = parseFloat(this.editProjectData.latitude);
        const longitude = parseFloat(this.editProjectData.longitude);

        // VALIDATE COORDINATES
        if (
            !Number.isFinite(latitude) ||
            !Number.isFinite(longitude) ||
            latitude < -90 ||
            latitude > 90 ||
            longitude < -180 ||
            longitude > 180
        ) {
            alert('Please enter valid map coordinates.');
            return;
        }

        // UPDATE EXISTING PROJECT
        Object.assign(this.selectedProject, {
            title: this.editProjectData.title,
            location: this.editProjectData.location,
            year: String(this.editProjectData.year),
            status: this.editProjectData.status,
            description: this.editProjectData.description,
            result: this.editProjectData.result,
            coordinates: [latitude, longitude]
        });

        // FIND THE MARKER CONNECTED TO THIS PROJECT
        const marker = this.markers.find(marker =>
            marker.project === this.selectedProject
        );

        if (marker) {
            marker.setLatLng([latitude, longitude]);
            marker.setTooltipContent(this.selectedProject.location);
        }

        // MOVE MAP TO UPDATED PROJECT LOCATION
        this.map.flyTo(
            [latitude, longitude],
            Math.max(this.map.getZoom(), 6),
            { duration: 1.2 }
        );

        // SAVE TO LOCAL STORAGE
        this.saveProjects();

        // CLOSE MODALS
        this.editProjectModalOpen = false;
        this.modalOpen = true;

    },


    // ADD NEW PROJECT
    addProject() {

        const latitude = Number(this.newProject.latitude);
        const longitude = Number(this.newProject.longitude);

        // VALIDATE COORDINATES
        if (
            !Number.isFinite(latitude) ||
            !Number.isFinite(longitude) ||
            latitude < -90 ||
            latitude > 90 ||
            longitude < -180 ||
            longitude > 180
        ) {

            alert('Please enter valid map coordinates.');
            return;

        }

        // CREATE PROJECT
        const project = {
            title: this.newProject.title,
            location: this.newProject.location,
            year: String(this.newProject.year),
            status: this.newProject.status,
            description: this.newProject.description,
            result: this.newProject.result,
            coordinates: [latitude, longitude]
        };

        // ADD TO PROJECT ARRAY
        this.projects.push(project);

        this.saveProjects();

        // CREATE MAP MARKER
        this.addProjectMarker(project);

        // REMOVE TEMPORARY LOCATION MARKER
        if (this.locationPickerMarker) {
            this.map.removeLayer(this.locationPickerMarker);
            this.locationPickerMarker = null;
        }

        // RESET FILTER
        this.filterStatus = 'All';

        // CLOSE ADD PROJECT MODAL
        this.addProjectModalOpen = false;

        // RESET FORM
        this.newProject = {
            title: '',
            location: '',
            year: new Date().getFullYear(),
            status: 'Completed',
            description: '',
            result: '',
            latitude: '',
            longitude: ''
        };

        // MOVE MAP TO NEW LOCATION
        this.map.flyTo(
            project.coordinates,
            6,
            { duration: 1.2 }
        );

    }

}));

// ALPINE
window.Alpine = Alpine;

Alpine.start();
