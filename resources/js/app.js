
import Alpine from 'alpinejs';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

// Register the project map component
Alpine.data('projectMap', () => ({
    map: null,
    modalOpen: false,
    selectedProject: null,

    // Temporary project data
    projects: [
        {
            location: 'Stockholm, Sweden',
            year: '2026',
            title: 'Sweden Ocean Cleanup',
            description: 'SeaClear carried out an ocean cleanup operation near Stockholm.',
            result: '3,000 tons of waste removed from the water.',
            status: 'Completed',
            coordinates: [59.3293, 18.0686]
        },
        {
            location: 'Amsterdam, Netherlands',
            year: '2026',
            title: 'Amsterdam Water Cleanup',
            description: 'SeaClear focused on removing waste from waterways around Amsterdam.',
            result: '800 tons of waste collected.',
            status: 'Completed',
            coordinates: [52.3676, 4.9041]
        },
        {
            location: 'England',
            year: '2026',
            title: 'England Coastal Cleanup',
            description: 'SeaClear worked along the English coastline to remove marine debris.',
            result: '1,500 tons of waste collected.',
            status: 'Completed',
            coordinates: [51.5074, -0.1278]
        }
    ],

    initMap(element) {
        this.map = L.map(element, {
            center: [50, 10],
            zoom: 4,
            scrollWheelZoom: true
        });

        // Dark map tiles
        L.tileLayer(
            'https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png?key=cb1_5mec_1_48cc18e40ad28d6c36acfb10',
            {
                attribution: '&copy; OpenStreetMap contributors &copy; CARTO',
                maxZoom: 19
            }
        ).addTo(this.map);

        // Add project markers
        this.projects.forEach(project => {
            const marker = L.circleMarker(project.coordinates, {
                radius: 9,
                color: '#a5f3fc',
                weight: 2,
                fillColor: '#06b6d4',
                fillOpacity: 1
            }).addTo(this.map);

            // Show project location
            marker.bindTooltip(project.location);

// Hover effect
            marker.on('mouseover', () => {
                marker.setStyle({
                    radius: 12,
                    fillColor: '#22d3ee',
                    weight: 3
                });
            });

            marker.on('mouseout', () => {
                marker.setStyle({
                    radius: 9,
                    fillColor: '#06b6d4',
                    weight: 2
                });
            });

            marker.bindTooltip(project.location);

            marker.on('click', () => {
                this.selectedProject = project;
                this.modalOpen = true;
            });
        });
    }
}));

window.Alpine = Alpine;

Alpine.start();
