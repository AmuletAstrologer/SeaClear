import Alpine from 'alpinejs';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import '@fontsource-variable/figtree';

// CARTO API KEY
const cartoKey = import.meta.env.VITE_CARTO_API_KEY;

// PROJECT MAP COMPONENT
Alpine.data('projectMap', (projects, isAdmin) => ({

    isAdmin: isAdmin,
    // MAP
    map: null,
    markers: [],

    locationPickerMarker: null,
    locationPickerControl: null,


    modalOpen: false,
    addProjectModalOpen: false,
    editProjectModalOpen: false,
    folderModalOpen: false,
    selectedProject: null,
    selectedFolder: null,

    // FILTER
    filterStatus: 'All',

    // PROJECT DATA FROM DATABASE
    projects: projects ?? [],

    // NEW PROJECT FORM
    newProject: {
        title: '',
        location: '',
        country: '',
        country_code: '',
        year: new Date().getFullYear(),
        status: 'Completed',
        description: '',
        result: '',
        latitude: '',
        longitude: ''
    },

    editProjectData: {
        title: '',
        location: '',
        country: '',
        country_code: '',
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

        // ADD GROUPED PROJECT MARKERS
        this.groupProjects(this.projects).forEach(group => {
            this.addProjectMarker(group);
        });

        // ADD LOCATION PICKER CONTROL FOR ADMINS ONLY
        if (this.isAdmin) {
            this.addLocationPickerControl();
        }
    },


    // LOCATION NAME -> COORDINATES
    async updateCoordinatesFromLocation() {

        const location = this.newProject.location.trim();

        if (!location) return;

        try {
            const params = new URLSearchParams({
                q: location,
                format: 'jsonv2',
                limit: '1',
                addressdetails: '1',
                'accept-language': 'en'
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

            const address = result.address || {};

            this.newProject.country = address.country || '';
            this.newProject.country_code = address.country_code || '';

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
                format: 'jsonv2',
                addressdetails: '1',
                'accept-language': 'en'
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

            this.newProject.location =
                place ||
                address.country ||
                result.display_name ||
                '';

            this.newProject.country = address.country || '';
            this.newProject.country_code = address.country_code || '';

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


// CREATE COUNTRY MARKER
    addProjectMarker(group) {

        const marker = L.marker(group.coordinates, {

            icon: L.divIcon({

                className: 'seaclear-country-marker',

                html: `
                <div class="seaclear-country-marker-inner">
                    ${group.projects.length}
                </div>
            `,

                iconSize: [38, 38],
                iconAnchor: [19, 19]

            })

        }).addTo(this.map);

        // SHOW COUNTRY AND PROJECT COUNT
        marker.bindTooltip(
            `${group.country} (${group.projects.length} projects)`
        );

        // OPEN COUNTRY FOLDER
        marker.on('click', () => {
            this.openFolder(group);
        });

        marker.group = group;

        this.markers.push(marker);

        return marker;

    },

    // REFRESH PROJECT MARKERS
    refreshProjectMarkers() {

        // REMOVE OLD MARKERS
        this.markers.forEach(marker => {
            this.map.removeLayer(marker);
        });

        this.markers = [];

        // CREATE UPDATED GROUPED MARKERS
        this.groupProjects(this.projects).forEach(group => {
            this.addProjectMarker(group);
        });

    },

    // GROUP PROJECTS BY COUNTRY
    groupProjects(projects) {

        const groups = {};

        projects.forEach(project => {

            const country = project.country?.trim() || 'Country not set';

            // Keep projects without a country separate until they are edited.
            const key = project.country?.trim().toLowerCase()
                || `unknown-${project.id}`;

            if (!groups[key]) {
                groups[key] = {
                    key,
                    country,
                    country_code: project.country_code || '',
                    projects: []
                };
            }

            if (!groups[key].country_code && project.country_code) {
                groups[key].country_code = project.country_code;
            }

            groups[key].projects.push(project);

        });

        const result = Object.values(groups);

        result.forEach(group => {

            // NEWEST PROJECT FIRST
            group.projects.sort((a, b) =>
                Number(b.id) - Number(a.id)
            );

            // FIND THE CENTRE OF THE PROJECT LOCATIONS
            const coordinates = group.projects.map(project =>
                project.coordinates
            );

            const latitude =
                coordinates.reduce((sum, point) => sum + point[0], 0)
                / coordinates.length;

            const longitude =
                coordinates.reduce((sum, point) => sum + point[1], 0)
                / coordinates.length;

            group.coordinates = [latitude, longitude];

        });

        // NEWEST FOLDER FIRST
        result.sort((a, b) =>
            Number(b.projects[0].id) - Number(a.projects[0].id)
        );

        return result;

    },


// FILTER AND GROUP PROJECTS
    filteredProjectGroups() {

        let projects = this.projects;

        if (this.filterStatus !== 'All') {
            projects = projects.filter(project =>
                project.status === this.filterStatus
            );
        }

        return this.groupProjects(projects);

    },


// OPEN COUNTRY FOLDER
    openFolder(group) {

        this.selectedFolder = group;

        // GET ALL PROJECT COORDINATES IN THE COUNTRY
        const coordinates = group.projects.map(project =>
            project.coordinates
        );

        // FRAME ALL PROJECT LOCATIONS
        const bounds = L.latLngBounds(coordinates);

        this.map.flyToBounds(bounds, {
            padding: [70, 70],
            maxZoom: 6,
            duration: 1.2
        });

        this.folderModalOpen = true;

    },

    // MOVE MAP TO PROJECT WITHOUT OPENING MODAL
    flyToProject(project) {

        this.map.flyTo(
            project.coordinates,
            Math.max(this.map.getZoom(), 6),
            {duration: 1.2}
        );

    },

    // OPEN PROJECT DETAILS MODAL
    openProject(project) {

        this.selectedProject = project;

        // CLOSE FOLDER
        this.folderModalOpen = false;

        // OPEN PROJECT DETAILS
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

    // OPEN EDIT PROJECT MODAL
    openEditProject() {

        const project = this.selectedProject;

        if (!project) return;

        this.editProjectData = {
            title: project.title,
            location: project.location,
            country: project.country || '',
            country_code: project.country_code || '',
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
                limit: '1',
                addressdetails: '1',
                'accept-language': 'en'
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

            const address = result.address || {};

            this.editProjectData.country = address.country || '';
            this.editProjectData.country_code = address.country_code || '';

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

        // UPDATE PROJECT IN DATABASE
        try {

            const response = await fetch(`/project/${this.selectedProject.id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    title: this.editProjectData.title,
                    location: this.editProjectData.location,
                    country: this.editProjectData.country,
                    country_code: this.editProjectData.country_code,
                    year: this.editProjectData.year,
                    status: this.editProjectData.status,
                    description: this.editProjectData.description,
                    result: this.editProjectData.result,
                    latitude: latitude,
                    longitude: longitude
                })
            });

            const data = await response.json();

            if (!response.ok) {
                const errors = Object.values(data.errors || {}).flat();

                alert(errors.join('\n') || 'Could not update project.');
                return;
            }

            // UPDATE EXISTING PROJECT
            Object.assign(this.selectedProject, {
                title: this.editProjectData.title,
                location: this.editProjectData.location,
                country: this.editProjectData.country,
                country_code: this.editProjectData.country_code,
                year: String(this.editProjectData.year),
                status: this.editProjectData.status,
                description: this.editProjectData.description,
                result: this.editProjectData.result,
                coordinates: [latitude, longitude]
            });

            // REFRESH PROJECT MARKERS
            this.refreshProjectMarkers();

            // MOVE MAP TO UPDATED PROJECT LOCATION
            this.map.flyTo(
                [latitude, longitude],
                Math.max(this.map.getZoom(), 6),
                {duration: 1.2}
            );

            // CLOSE MODALS
            this.editProjectModalOpen = false;
            this.modalOpen = true;

            // SHOW SUCCESS MESSAGE
            alert('Project updated successfully!');

        } catch (error) {

            console.error('Edit project error:', error);
            alert('Something went wrong while updating the project.');

        }

    },

    async deleteProject() {

        if (!confirm('Are you sure you want to delete this project?')) {
            return;
        }

        try {
            const response = await fetch(`/project/${this.selectedProject.id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
            });

            if (!response.ok) {
                throw new Error('Failed to delete project.');
            }

            window.location.reload();

        } catch (error) {
            console.error(error);
            alert('Something went wrong while deleting the project.');
        }
    },


// ADD NEW PROJECT
    async addProject() {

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

        // SAVE PROJECT TO DATABASE
        try {

            const response = await fetch('/project', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    title: this.newProject.title,
                    location: this.newProject.location,
                    country: this.newProject.country,
                    country_code: this.newProject.country_code,
                    year: this.newProject.year,
                    status: this.newProject.status,
                    description: this.newProject.description,
                    result: this.newProject.result,
                    latitude: latitude,
                    longitude: longitude
                })
            });

            const data = await response.json();

            if (!response.ok) {

                const errors = Object.values(data.errors || {}).flat();

                alert(errors.join('\n') || 'Could not add project.');
                return;

            }

            // CREATE PROJECT
            const project = {
                id: data.id,
                title: this.newProject.title,
                location: this.newProject.location,
                country: this.newProject.country,
                country_code: this.newProject.country_code,
                year: String(this.newProject.year),
                status: this.newProject.status,
                description: this.newProject.description,
                result: this.newProject.result,
                coordinates: [latitude, longitude]
            };

            // REMOVE TEMPORARY LOCATION MARKER
            if (this.locationPickerMarker) {
                this.map.removeLayer(this.locationPickerMarker);
                this.locationPickerMarker = null;
            }

            // ADD PROJECT TO ARRAY
            this.projects.push(project);

            // REFRESH PROJECT MARKERS
            this.refreshProjectMarkers();

            // RESET FILTER
            this.filterStatus = 'All';

            // CLOSE ADD PROJECT MODAL
            this.addProjectModalOpen = false;

            // RESET FORM
            this.newProject = {
                title: '',
                location: '',
                country: '',
                country_code: '',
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
                {duration: 1.2}
            );

            // SHOW SUCCESS MESSAGE
            alert('Project added successfully!');

        } catch (error) {

            console.error('Add project error:', error);
            alert('Something went wrong while adding the project.');

        }

    }

}));

// ALPINE
window.Alpine = Alpine;

Alpine.start();
