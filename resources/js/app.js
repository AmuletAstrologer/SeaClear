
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

    // INITIALIZE MAP
    initMap(element) {

        const worldBounds = L.latLngBounds(
            [-85.05112878, -180],
            [85.05112878, 180]
        );

        this.map = L.map(element, {
            center: [50, 10],
            zoom: 4,

            // ZOOM LIMITS
            minZoom: 3,
            maxZoom: 19,

            scrollWheelZoom: true,

            // WORLD BOUNDARIES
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

        // ADD PROJECT MARKERS
        this.projects.forEach(project => {
            this.addProjectMarker(project);
        });

        // UPDATE MARKERS WHEN ZOOMING
        this.map.on('zoomend', () => {
            this.updateMarkerSizes();
        });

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

        // CREATE MAP MARKER
        this.addProjectMarker(project);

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
