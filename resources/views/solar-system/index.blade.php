<x-app-layout>
    <div id="solar-system-page" class="relative w-full min-h-screen overflow-hidden bg-black dark:bg-black">
        
        <!-- Zoom Controls -->
        <div id="zoom-controls" class="fixed top-20 left-4 md:left-6 z-10 flex flex-col gap-3">
            <button class="zoom-btn" id="zoom-in" title="Zoom In">+</button>
            <button class="zoom-btn" id="zoom-out" title="Zoom Out">−</button>
            <button class="zoom-btn" id="reset-view" title="Reset View">⟲</button>
        </div>

        <!-- Info Panel -->
        <div id="info-panel" class="fixed top-20 right-4 md:right-6 z-10 max-w-[300px]">
            <h2 class="text-xl font-bold mb-2 bg-gradient-to-r from-cyan-400 to-blue-500 bg-clip-text text-transparent">
                Galactic Explorer Ultra
            </h2>
            <div id="planet-info" class="text-sm text-gray-300 dark:text-gray-300 mt-3">
                <p class="font-semibold text-gray-800 dark:text-white mb-1">The Sun</p>
                <p class="text-xs text-gray-600 dark:text-gray-400">Temperature: 5,778 K</p>
                <p class="text-xs text-gray-600 dark:text-gray-400">Mass: 1.989 × 10³⁰ kg</p>
                <p class="text-xs text-gray-600 dark:text-gray-400 mt-2">Explore our solar system with realistic lighting and physically accurate planet rendering.</p>
            </div>
        </div>

        <!-- Controls -->
        <div id="controls" class="fixed bottom-6 left-1/2 -translate-x-1/2 z-10">
            <label class="control-label">
                <input type="checkbox" id="toggle-orbits" checked> 
                <span>Show Orbits</span>
            </label>
            <label class="control-label">
                <input type="checkbox" id="toggle-labels" checked> 
                <span>Show Labels</span>
            </label>
            <label class="control-label">
                <span>Speed:</span>
                <input type="range" id="speed-slider" min="0" max="3" step="0.1" value="1" class="ml-2">
            </label>
        </div>

        <!-- Three.js Container -->
        <div id="three-container" class="fixed top-0 left-0 w-full h-full z-[1]"></div>
    </div>

    <style>
        /* Info Panel - Adaptive to light/dark mode */
        #info-panel {
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
        }

        /* Light mode adjustment for info panel */
        @media (prefers-color-scheme: light) {
            #info-panel {
                background: rgba(255, 255, 255, 0.95);
                border: 1px solid rgba(0, 0, 0, 0.1);
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            }
        }

        /* If using class-based dark mode */
        html:not(.dark) #info-panel {
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(0, 0, 0, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }
        
        /* Controls Panel - Adaptive */
        #controls {
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            padding: 15px 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        @media (prefers-color-scheme: light) {
            #controls {
                background: rgba(255, 255, 255, 0.95);
                border: 1px solid rgba(0, 0, 0, 0.1);
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            }
        }

        html:not(.dark) #controls {
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(0, 0, 0, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }
        
        /* Zoom Buttons - Adaptive */
        .zoom-btn {
            width: 45px;
            height: 45px;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            color: white;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3);
        }

        @media (prefers-color-scheme: light) {
            .zoom-btn {
                background: rgba(255, 255, 255, 0.95);
                border: 1px solid rgba(0, 0, 0, 0.1);
                color: #1f2937;
                box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
            }
        }

        html:not(.dark) .zoom-btn {
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(0, 0, 0, 0.1);
            color: #1f2937;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
        }
        
        .zoom-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.4);
            transform: scale(1.05);
        }

        @media (prefers-color-scheme: light) {
            .zoom-btn:hover {
                background: rgba(229, 231, 235, 1);
                border-color: rgba(0, 0, 0, 0.2);
            }
        }

        html:not(.dark) .zoom-btn:hover {
            background: rgba(229, 231, 235, 1);
            border-color: rgba(0, 0, 0, 0.2);
        }
        
        .zoom-btn:active {
            transform: scale(0.95);
        }
        
        /* Control Labels - Adaptive */
        .control-label {
            color: white;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            user-select: none;
        }

        @media (prefers-color-scheme: light) {
            .control-label {
                color: #1f2937;
            }
        }

        html:not(.dark) .control-label {
            color: #1f2937;
        }
        
        input[type="checkbox"] {
            cursor: pointer;
            width: 16px;
            height: 16px;
            accent-color: #3b82f6;
        }
        
        input[type="range"] {
            cursor: pointer;
            width: 120px;
            accent-color: #3b82f6;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            #info-panel {
                top: 60px;
                right: 10px;
                max-width: 250px;
                padding: 15px;
                font-size: 12px;
            }
            
            #controls {
                bottom: 10px;
                padding: 10px 15px;
                font-size: 12px;
                gap: 10px;
            }
            
            #zoom-controls {
                top: 60px;
                left: 10px;
            }
            
            .zoom-btn {
                width: 40px;
                height: 40px;
                font-size: 20px;
            }

            .control-label {
                font-size: 11px;
            }

            input[type="range"] {
                width: 80px;
            }
        }

        /* Ensure canvas doesn't interfere with navbar */
        #three-container canvas {
            display: block;
        }
    </style>

    <script src="https://unpkg.com/three@0.146.0/build/three.min.js"></script>
    <script src="https://unpkg.com/three@0.146.0/examples/js/controls/OrbitControls.js"></script>
    
    <script>
        // Polyfill for roundRect if not supported
        if (!CanvasRenderingContext2D.prototype.roundRect) {
            CanvasRenderingContext2D.prototype.roundRect = function(x, y, width, height, radius) {
                this.beginPath();
                this.moveTo(x + radius, y);
                this.lineTo(x + width - radius, y);
                this.arcTo(x + width, y, x + width, y + radius, radius);
                this.lineTo(x + width, y + height - radius);
                this.arcTo(x + width, y + height, x + width - radius, y + height, radius);
                this.lineTo(x + radius, y + height);
                this.arcTo(x, y + height, x, y + height - radius, radius);
                this.lineTo(x, y + radius);
                this.arcTo(x, y, x + radius, y, radius);
                this.closePath();
            };
        }

        // ==================== SETUP ====================
        const container = document.getElementById('three-container');
        
        const scene = new THREE.Scene();
        scene.background = new THREE.Color(0x000000);
        scene.fog = new THREE.FogExp2(0x000000, 0.00012);

        const camera = new THREE.PerspectiveCamera(50, container.clientWidth / container.clientHeight, 0.1, 15000);
        camera.position.set(0, 500, 1000);

        const renderer = new THREE.WebGLRenderer({ antialias: true });
        renderer.setSize(container.clientWidth, container.clientHeight);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        renderer.toneMapping = THREE.ACESFilmicToneMapping;
        renderer.toneMappingExposure = 1.5;
        renderer.shadowMap.enabled = true;
        renderer.shadowMap.type = THREE.PCFSoftShadowMap;
        container.appendChild(renderer.domElement);

        const controls = new THREE.OrbitControls(camera, renderer.domElement);
        controls.enableDamping = true;
        controls.dampingFactor = 0.05;
        controls.minDistance = 80;
        controls.maxDistance = 4000;
        controls.enablePan = true;

        // ==================== LIGHTING ====================
        const ambientLight = new THREE.AmbientLight(0x333333, 0.4);
        scene.add(ambientLight);

        const sunLight = new THREE.PointLight(0xfff4e6, 15, 8000, 1.2);
        sunLight.position.set(0, 0, 0);
        sunLight.castShadow = true;
        sunLight.shadow.mapSize.width = 4096;
        sunLight.shadow.mapSize.height = 4096;
        sunLight.shadow.camera.near = 50;
        sunLight.shadow.camera.far = 8000;
        scene.add(sunLight);

        const rimLight = new THREE.DirectionalLight(0x4477ff, 0.3);
        rimLight.position.set(500, 300, -500);
        scene.add(rimLight);

        // ==================== PROCEDURAL TEXTURES ====================
        function createProceduralTexture(type, color1, color2, size = 512) {
            const canvas = document.createElement('canvas');
            canvas.width = size;
            canvas.height = size;
            const ctx = canvas.getContext('2d');

            if (type === 'sun') {
                const gradient = ctx.createRadialGradient(size/2, size/2, 0, size/2, size/2, size/2);
                gradient.addColorStop(0, '#fff4d6');
                gradient.addColorStop(0.5, '#ffaa00');
                gradient.addColorStop(1, '#ff6600');
                ctx.fillStyle = gradient;
                ctx.fillRect(0, 0, size, size);

                for (let i = 0; i < 5000; i++) {
                    ctx.fillStyle = `rgba(255, ${100 + Math.random() * 100}, 0, ${Math.random() * 0.3})`;
                    ctx.fillRect(Math.random() * size, Math.random() * size, 2, 2);
                }
            } else if (type === 'rocky') {
                ctx.fillStyle = color1;
                ctx.fillRect(0, 0, size, size);
                
                for (let i = 0; i < 3000; i++) {
                    const x = Math.random() * size;
                    const y = Math.random() * size;
                    const r = Math.random() * 8;
                    ctx.fillStyle = Math.random() > 0.5 ? color2 : color1;
                    ctx.globalAlpha = 0.3 + Math.random() * 0.4;
                    ctx.beginPath();
                    ctx.arc(x, y, r, 0, Math.PI * 2);
                    ctx.fill();
                }
            } else if (type === 'gas') {
                const numBands = 20 + Math.floor(Math.random() * 10);
                for (let i = 0; i < numBands; i++) {
                    const y = (i / numBands) * size;
                    const bandHeight = size / numBands;
                    const hue = Math.random() * 30 + (color1 === '#d4a574' ? 20 : 180);
                    const lightness = 40 + Math.random() * 30;
                    ctx.fillStyle = `hsl(${hue}, 60%, ${lightness}%)`;
                    ctx.fillRect(0, y, size, bandHeight);
                }
                
                for (let i = 0; i < 800; i++) {
                    ctx.fillStyle = `rgba(255, 255, 255, ${Math.random() * 0.2})`;
                    ctx.fillRect(Math.random() * size, Math.random() * size, 
                                Math.random() * 30, Math.random() * 5);
                }
            } else if (type === 'earth') {
                ctx.fillStyle = '#1e3a8a';
                ctx.fillRect(0, 0, size, size);
                
                for (let i = 0; i < 15; i++) {
                    ctx.fillStyle = '#22c55e';
                    ctx.globalAlpha = 0.7;
                    const x = Math.random() * size;
                    const y = Math.random() * size;
                    ctx.beginPath();
                    for (let j = 0; j < 20; j++) {
                        const angle = (j / 20) * Math.PI * 2;
                        const r = 30 + Math.random() * 100;
                        ctx.lineTo(x + Math.cos(angle) * r, y + Math.sin(angle) * r);
                    }
                    ctx.closePath();
                    ctx.fill();
                }
                
                ctx.fillStyle = '#ffffff';
                ctx.globalAlpha = 0.9;
                ctx.fillRect(0, 0, size, 40);
                ctx.fillRect(0, size - 40, size, 40);
            }

            ctx.globalAlpha = 1.0;
            return new THREE.CanvasTexture(canvas);
        }

        function createNormalMap(size = 512) {
            const canvas = document.createElement('canvas');
            canvas.width = size;
            canvas.height = size;
            const ctx = canvas.getContext('2d');
            
            const imageData = ctx.createImageData(size, size);
            for (let i = 0; i < imageData.data.length; i += 4) {
                imageData.data[i] = 128 + Math.random() * 50 - 25;
                imageData.data[i + 1] = 128 + Math.random() * 50 - 25;
                imageData.data[i + 2] = 200 + Math.random() * 55;
                imageData.data[i + 3] = 255;
            }
            ctx.putImageData(imageData, 0, 0);
            return new THREE.CanvasTexture(canvas);
        }

        // ==================== SUN ====================
        const sunGeometry = new THREE.SphereGeometry(70, 64, 64);
        const sunTexture = createProceduralTexture('sun', null, null, 1024);
        const sunMaterial = new THREE.MeshBasicMaterial({ 
            map: sunTexture,
            color: 0xffcc77
        });
        const sun = new THREE.Mesh(sunGeometry, sunMaterial);
        scene.add(sun);

        const coronaLayers = [
            { size: 90, opacity: 0.15, color: 0xffbb44 },
            { size: 110, opacity: 0.08, color: 0xffaa33 },
            { size: 135, opacity: 0.04, color: 0xff9922 }
        ];

        coronaLayers.forEach(layer => {
            const coronaGeometry = new THREE.SphereGeometry(layer.size, 32, 32);
            const coronaMaterial = new THREE.MeshBasicMaterial({
                color: layer.color,
                transparent: true,
                opacity: layer.opacity,
                side: THREE.BackSide,
                blending: THREE.AdditiveBlending
            });
            const corona = new THREE.Mesh(coronaGeometry, coronaMaterial);
            scene.add(corona);
        });

        // ==================== PLANET DATA ====================
        const planetsData = [
            { 
                name: 'Mercury', size: 12, distance: 200, speed: 0.024, rotationSpeed: 0.004,
                type: 'rocky', color1: '#8c7853', color2: '#6b5d47', roughness: 0.95, metalness: 0.05,
                info: 'Closest to the Sun • No atmosphere • Cratered surface'
            },
            { 
                name: 'Venus', size: 18, distance: 300, speed: 0.018, rotationSpeed: 0.002,
                type: 'rocky', color1: '#e8a858', color2: '#d49847', roughness: 0.7, metalness: 0.1,
                hasAtmosphere: true, atmosphereColor: 0xffcc88,
                info: 'Hottest planet • Thick CO₂ atmosphere • Retrograde rotation'
            },
            { 
                name: 'Earth', size: 20, distance: 420, speed: 0.015, rotationSpeed: 0.01,
                type: 'earth', roughness: 0.5, metalness: 0.4,
                hasAtmosphere: true, atmosphereColor: 0x4488ff, hasClouds: true,
                info: 'Our home • 71% water coverage • Only known life-bearing world'
            },
            { 
                name: 'Mars', size: 14, distance: 560, speed: 0.012, rotationSpeed: 0.009,
                type: 'rocky', color1: '#cd5c5c', color2: '#8b3a3a', roughness: 0.9, metalness: 0.1,
                hasAtmosphere: true, atmosphereColor: 0xff8855, atmosphereOpacity: 0.08,
                info: 'The Red Planet • Polar ice caps • Largest volcano in solar system'
            },
            { 
                name: 'Jupiter', size: 55, distance: 800, speed: 0.008, rotationSpeed: 0.02,
                type: 'gas', color1: '#d4a574', roughness: 0.6, metalness: 0.2,
                hasAtmosphere: true, atmosphereColor: 0xd4a574,
                info: 'Largest planet • Great Red Spot storm • 79 known moons'
            },
            { 
                name: 'Saturn', size: 48, distance: 1050, speed: 0.006, rotationSpeed: 0.018,
                type: 'gas', color1: '#f4e8c1', roughness: 0.6, metalness: 0.2,
                hasRing: true, hasAtmosphere: true, atmosphereColor: 0xf4e8c1,
                info: 'Iconic ring system • Lowest density • 82 known moons'
            },
            { 
                name: 'Uranus', size: 32, distance: 1350, speed: 0.004, rotationSpeed: 0.012,
                type: 'gas', color1: '#4fd0e7', roughness: 0.5, metalness: 0.3,
                hasAtmosphere: true, atmosphereColor: 0x4fd0e7,
                info: 'Ice giant • Rotates on its side • Faint ring system'
            },
            { 
                name: 'Neptune', size: 30, distance: 1600, speed: 0.003, rotationSpeed: 0.011,
                type: 'gas', color1: '#4169e1', roughness: 0.5, metalness: 0.3,
                hasAtmosphere: true, atmosphereColor: 0x4169e1,
                info: 'Farthest planet • Fastest winds • Deep blue color'
            }
        ];

        const planetMeshes = [];
        const orbitLines = [];
        const labels = [];

        // ==================== CREATE PLANETS ====================
        planetsData.forEach((data, index) => {
            const orbitGeometry = new THREE.RingGeometry(data.distance - 0.8, data.distance + 0.8, 256);
            const orbitMaterial = new THREE.MeshBasicMaterial({ 
                color: 0x555555, opacity: 0.25, transparent: true, side: THREE.DoubleSide 
            });
            const orbit = new THREE.Mesh(orbitGeometry, orbitMaterial);
            orbit.rotation.x = Math.PI / 2;
            scene.add(orbit);
            orbitLines.push(orbit);

            let texture;
            if (data.type === 'earth') {
                texture = createProceduralTexture('earth', null, null, 1024);
            } else if (data.type === 'gas') {
                texture = createProceduralTexture('gas', data.color1, null, 1024);
            } else {
                texture = createProceduralTexture('rocky', data.color1, data.color2, 1024);
            }

            const normalMap = createNormalMap(512);

            const planetMaterial = new THREE.MeshStandardMaterial({ 
                map: texture,
                normalMap: normalMap,
                normalScale: new THREE.Vector2(0.5, 0.5),
                roughness: data.roughness,
                metalness: data.metalness,
                emissive: 0x000000,
                emissiveIntensity: 0
            });

            const planetGeometry = new THREE.SphereGeometry(data.size, 64, 64);
            const planet = new THREE.Mesh(planetGeometry, planetMaterial);
            planet.castShadow = true;
            planet.receiveShadow = true;
            planet.userData = { name: data.name, info: data.info };
            scene.add(planet);

            if (data.hasAtmosphere) {
                const atmosphereGeometry = new THREE.SphereGeometry(data.size + 2.5, 64, 64);
                const atmosphereMaterial = new THREE.MeshBasicMaterial({
                    color: data.atmosphereColor,
                    transparent: true,
                    opacity: data.atmosphereOpacity || 0.15,
                    side: THREE.BackSide,
                    blending: THREE.AdditiveBlending
                });
                const atmosphere = new THREE.Mesh(atmosphereGeometry, atmosphereMaterial);
                planet.add(atmosphere);
                planet.userData.atmosphere = atmosphere;
            }

            if (data.hasClouds) {
                const cloudGeometry = new THREE.SphereGeometry(data.size + 0.8, 64, 64);
                const cloudTexture = createProceduralTexture('rocky', '#ffffff', '#e0e0e0', 512);
                const cloudMaterial = new THREE.MeshStandardMaterial({
                    map: cloudTexture,
                    transparent: true,
                    opacity: 0.35,
                    roughness: 1,
                    metalness: 0
                });
                const clouds = new THREE.Mesh(cloudGeometry, cloudMaterial);
                planet.add(clouds);
                planet.userData.clouds = clouds;
            }

            if (data.hasRing) {
                const ringGeometry = new THREE.RingGeometry(data.size + 12, data.size + 50, 128);
                
                const ringCanvas = document.createElement('canvas');
                ringCanvas.width = 512;
                ringCanvas.height = 512;
                const ringCtx = ringCanvas.getContext('2d');
                const ringGradient = ringCtx.createRadialGradient(256, 256, 150, 256, 256, 256);
                ringGradient.addColorStop(0, 'rgba(210, 180, 140, 0.9)');
                ringGradient.addColorStop(0.3, 'rgba(139, 119, 101, 0.7)');
                ringGradient.addColorStop(0.5, 'rgba(210, 180, 140, 0.6)');
                ringGradient.addColorStop(0.7, 'rgba(169, 149, 131, 0.5)');
                ringGradient.addColorStop(1, 'rgba(139, 119, 101, 0.3)');
                ringCtx.fillStyle = ringGradient;
                ringCtx.fillRect(0, 0, 512, 512);
                
                const ringTexture = new THREE.CanvasTexture(ringCanvas);
                const ringMaterial = new THREE.MeshStandardMaterial({ 
                    map: ringTexture,
                    side: THREE.DoubleSide,
                    transparent: true,
                    opacity: 0.85,
                    roughness: 0.8,
                    metalness: 0.1
                });
                const ring = new THREE.Mesh(ringGeometry, ringMaterial);
                ring.rotation.x = Math.PI / 2.2;
                ring.castShadow = true;
                ring.receiveShadow = true;
                planet.add(ring);
                planet.userData.ring = ring;
            }

            const labelCanvas = document.createElement('canvas');
            labelCanvas.width = 512;
            labelCanvas.height = 128;
            const labelCtx = labelCanvas.getContext('2d');
            labelCtx.fillStyle = 'rgba(0, 0, 0, 0.7)';
            labelCtx.roundRect(30, 20, 452, 88, 20);
            labelCtx.fill();
            labelCtx.font = 'Bold 48px Arial';
            labelCtx.fillStyle = '#ffffff';
            labelCtx.textAlign = 'center';
            labelCtx.fillText(data.name.toUpperCase(), 256, 75);
            
            const labelTexture = new THREE.CanvasTexture(labelCanvas);
            const labelMaterial = new THREE.SpriteMaterial({ 
                map: labelTexture, 
                transparent: true,
                depthTest: false
            });
            const label = new THREE.Sprite(labelMaterial);
            label.scale.set(80, 20, 1);
            scene.add(label);
            labels.push(label);

            planetMeshes.push({ 
                mesh: planet, 
                label: label,
                data: data, 
                angle: Math.random() * Math.PI * 2 
            });
        });

        // ==================== ASTEROID BELT ====================
        const asteroidGroup = new THREE.Group();
        const asteroidGeometries = [
            new THREE.DodecahedronGeometry(1),
            new THREE.IcosahedronGeometry(1, 0),
            new THREE.TetrahedronGeometry(1)
        ];

        for (let i = 0; i < 1200; i++) {
            const geometry = asteroidGeometries[Math.floor(Math.random() * asteroidGeometries.length)];
            const size = 0.5 + Math.random() * 2.5;
            const material = new THREE.MeshStandardMaterial({ 
                color: new THREE.Color().setHSL(0.1, 0.1, 0.2 + Math.random() * 0.3),
                roughness: 0.95,
                metalness: 0.1
            });
            const asteroid = new THREE.Mesh(geometry, material);
            asteroid.scale.setScalar(size);
            
            const distance = 640 + Math.random() * 80;
            const angle = Math.random() * Math.PI * 2;
            asteroid.position.set(
                Math.cos(angle) * distance, 
                (Math.random() - 0.5) * 35, 
                Math.sin(angle) * distance
            );
            asteroid.rotation.set(
                Math.random() * Math.PI,
                Math.random() * Math.PI,
                Math.random() * Math.PI
            );
            asteroid.castShadow = true;
            asteroid.receiveShadow = true;
            asteroid.userData.rotationSpeed = {
                x: (Math.random() - 0.5) * 0.02,
                y: (Math.random() - 0.5) * 0.02,
                z: (Math.random() - 0.5) * 0.02
            };
            asteroidGroup.add(asteroid);
        }
        scene.add(asteroidGroup);

        // ==================== STARFIELD ====================
        const starGeometry = new THREE.BufferGeometry();
        const starPositions = [];
        const starColors = [];
        const starSizes = [];

        for (let i = 0; i < 25000; i++) {
            const theta = Math.random() * Math.PI * 2;
            const phi = Math.acos(Math.random() * 2 - 1);
            const r = 5000 + Math.random() * 5000;
            
            starPositions.push(
                r * Math.sin(phi) * Math.cos(theta),
                r * Math.sin(phi) * Math.sin(theta),
                r * Math.cos(phi)
            );
            
            const temp = Math.random();
            if (temp < 0.3) {
                starColors.push(0.7, 0.8, 1.0);
            } else if (temp < 0.7) {
                starColors.push(1.0, 1.0, 1.0);
            } else {
                starColors.push(1.0, 0.8, 0.6);
            }
            
            starSizes.push(0.5 + Math.random() * 2);
        }

        starGeometry.setAttribute('position', new THREE.Float32BufferAttribute(starPositions, 3));
        starGeometry.setAttribute('color', new THREE.Float32BufferAttribute(starColors, 3));
        starGeometry.setAttribute('size', new THREE.Float32BufferAttribute(starSizes, 1));

        const starMaterial = new THREE.PointsMaterial({ 
            size: 2.5,
            vertexColors: true,
            transparent: true,
            opacity: 1.0,
            sizeAttenuation: true
        });

        const stars = new THREE.Points(starGeometry, starMaterial);
        scene.add(stars);

        // ==================== NEBULAE ====================
        // Create multiple colorful nebulae in the background
        const nebulaColors = [
            { color: 0x8844ff, position: [3000, 1500, -4000], size: 1800, opacity: 0.12 },  // Purple
            { color: 0xff4488, position: [-3500, -1000, -3500], size: 1500, opacity: 0.10 }, // Pink
            { color: 0x44ffff, position: [2500, -2000, -4500], size: 2000, opacity: 0.08 },  // Cyan
            { color: 0xff8844, position: [-2000, 2500, -3800], size: 1600, opacity: 0.11 },  // Orange
            { color: 0x44ff88, position: [4000, 500, -5000], size: 1400, opacity: 0.09 },    // Green
            { color: 0x8888ff, position: [-4500, -1500, -4200], size: 1700, opacity: 0.10 }  // Blue
        ];

        nebulaColors.forEach((nebula, index) => {
            // Create nebula texture
            const nebulaCanvas = document.createElement('canvas');
            nebulaCanvas.width = 512;
            nebulaCanvas.height = 512;
            const nebulaCtx = nebulaCanvas.getContext('2d');
            
            // Multiple gradient layers for depth
            const gradient = nebulaCtx.createRadialGradient(256, 256, 0, 256, 256, 256);
            const color = new THREE.Color(nebula.color);
            const colorStr = `rgb(${Math.floor(color.r * 255)}, ${Math.floor(color.g * 255)}, ${Math.floor(color.b * 255)})`;
            
            gradient.addColorStop(0, colorStr);
            gradient.addColorStop(0.3, colorStr.replace('rgb', 'rgba').replace(')', ', 0.6)'));
            gradient.addColorStop(0.6, colorStr.replace('rgb', 'rgba').replace(')', ', 0.3)'));
            gradient.addColorStop(1, 'rgba(0, 0, 0, 0)');
            
            nebulaCtx.fillStyle = gradient;
            nebulaCtx.fillRect(0, 0, 512, 512);
            
            // Add some noise/dust particles
            for (let i = 0; i < 300; i++) {
                const x = Math.random() * 512;
                const y = Math.random() * 512;
                const size = Math.random() * 3;
                nebulaCtx.fillStyle = `rgba(255, 255, 255, ${Math.random() * 0.3})`;
                nebulaCtx.fillRect(x, y, size, size);
            }
            
            const nebulaTexture = new THREE.CanvasTexture(nebulaCanvas);
            const nebulaMaterial = new THREE.SpriteMaterial({
                map: nebulaTexture,
                color: nebula.color,
                transparent: true,
                opacity: nebula.opacity,
                blending: THREE.AdditiveBlending,
                depthWrite: false
            });
            
            const nebulaSprite = new THREE.Sprite(nebulaMaterial);
            nebulaSprite.position.set(...nebula.position);
            nebulaSprite.scale.set(nebula.size, nebula.size, 1);
            nebulaSprite.userData.rotationSpeed = (Math.random() - 0.5) * 0.0001;
            scene.add(nebulaSprite);
        });

        // ==================== DISTANT GALAXIES ====================
        const galaxies = [];
        const galaxyData = [
            { position: [5500, 2000, -6000], size: 400, rotation: 0.3, color: 0xffffcc, type: 'spiral' },
            { position: [-6000, -2500, -7000], size: 350, rotation: 0.8, color: 0xffccff, type: 'spiral' },
            { position: [4500, -3000, -6500], size: 300, rotation: 1.2, color: 0xccffff, type: 'elliptical' },
            { position: [-5000, 3500, -6800], size: 280, rotation: 0.5, color: 0xffffee, type: 'spiral' },
            { position: [6500, 1000, -7500], size: 320, rotation: 1.5, color: 0xffeedd, type: 'elliptical' }
        ];

        galaxyData.forEach(galaxy => {
            const galaxyCanvas = document.createElement('canvas');
            galaxyCanvas.width = 256;
            galaxyCanvas.height = 256;
            const ctx = galaxyCanvas.getContext('2d');
            
            if (galaxy.type === 'spiral') {
                // Spiral galaxy
                const centerX = 128;
                const centerY = 128;
                
                // Core
                const coreGradient = ctx.createRadialGradient(centerX, centerY, 0, centerX, centerY, 30);
                coreGradient.addColorStop(0, '#ffffff');
                coreGradient.addColorStop(0.5, '#ffeecc');
                coreGradient.addColorStop(1, 'rgba(255, 238, 204, 0)');
                ctx.fillStyle = coreGradient;
                ctx.fillRect(0, 0, 256, 256);
                
                // Spiral arms
                ctx.save();
                ctx.translate(centerX, centerY);
                ctx.rotate(galaxy.rotation);
                
                for (let arm = 0; arm < 3; arm++) {
                    const armRotation = (arm * Math.PI * 2) / 3;
                    ctx.save();
                    ctx.rotate(armRotation);
                    
                    for (let i = 0; i < 200; i++) {
                        const t = i / 200;
                        const angle = t * Math.PI * 4;
                        const radius = t * 80;
                        const x = Math.cos(angle) * radius;
                        const y = Math.sin(angle) * radius;
                        
                        ctx.fillStyle = `rgba(200, 200, 255, ${(1 - t) * 0.3})`;
                        ctx.fillRect(x - 1, y - 1, 2, 2);
                    }
                    ctx.restore();
                }
                ctx.restore();
                
            } else {
                // Elliptical galaxy
                const gradient = ctx.createRadialGradient(128, 128, 0, 128, 128, 100);
                gradient.addColorStop(0, '#ffffee');
                gradient.addColorStop(0.3, '#ffeecc');
                gradient.addColorStop(0.7, 'rgba(255, 238, 204, 0.3)');
                gradient.addColorStop(1, 'rgba(255, 238, 204, 0)');
                ctx.fillStyle = gradient;
                
                ctx.save();
                ctx.translate(128, 128);
                ctx.scale(1, 0.6);
                ctx.beginPath();
                ctx.arc(0, 0, 100, 0, Math.PI * 2);
                ctx.fill();
                ctx.restore();
            }
            
            // Add stars to galaxy
            for (let i = 0; i < 50; i++) {
                const x = 128 + (Math.random() - 0.5) * 150;
                const y = 128 + (Math.random() - 0.5) * 150;
                ctx.fillStyle = `rgba(255, 255, 255, ${Math.random() * 0.5})`;
                ctx.fillRect(x, y, 1, 1);
            }
            
            const galaxyTexture = new THREE.CanvasTexture(galaxyCanvas);
            const galaxyMaterial = new THREE.SpriteMaterial({
                map: galaxyTexture,
                color: galaxy.color,
                transparent: true,
                opacity: 0.4,
                blending: THREE.AdditiveBlending,
                depthWrite: false
            });
            
            const galaxySprite = new THREE.Sprite(galaxyMaterial);
            galaxySprite.position.set(...galaxy.position);
            galaxySprite.scale.set(galaxy.size, galaxy.size, 1);
            galaxySprite.userData.rotationSpeed = 0.0001;
            scene.add(galaxySprite);
            galaxies.push(galaxySprite);
        });

        // ==================== PULSARS / DISTANT STARS ====================
        const pulsars = [];
        for (let i = 0; i < 15; i++) {
            const angle = Math.random() * Math.PI * 2;
            const phi = Math.random() * Math.PI;
            const distance = 7000 + Math.random() * 3000;
            
            const pulsarGeometry = new THREE.SphereGeometry(3, 8, 8);
            const pulsarColor = new THREE.Color().setHSL(Math.random(), 0.8, 0.6);
            const pulsarMaterial = new THREE.MeshBasicMaterial({
                color: pulsarColor,
                transparent: true,
                opacity: 0.8
            });
            
            const pulsar = new THREE.Mesh(pulsarGeometry, pulsarMaterial);
            pulsar.position.set(
                Math.sin(phi) * Math.cos(angle) * distance,
                Math.cos(phi) * distance,
                Math.sin(phi) * Math.sin(angle) * distance
            );
            
            // Add glow
            const glowGeometry = new THREE.SphereGeometry(8, 8, 8);
            const glowMaterial = new THREE.MeshBasicMaterial({
                color: pulsarColor,
                transparent: true,
                opacity: 0.2,
                blending: THREE.AdditiveBlending
            });
            const glow = new THREE.Mesh(glowGeometry, glowMaterial);
            glow.position.copy(pulsar.position);
            
            pulsar.userData = {
                glow: glow,
                pulseSpeed: 0.5 + Math.random() * 1.5,
                pulsePhase: Math.random() * Math.PI * 2
            };
            
            scene.add(pulsar);
            scene.add(glow);
            pulsars.push(pulsar);
        }

        // ==================== SPACE DUST CLOUDS ====================
        const dustClouds = [];
        for (let i = 0; i < 20; i++) {
            const dustCanvas = document.createElement('canvas');
            dustCanvas.width = 128;
            dustCanvas.height = 128;
            const dustCtx = dustCanvas.getContext('2d');
            
            const gradient = dustCtx.createRadialGradient(64, 64, 0, 64, 64, 64);
            gradient.addColorStop(0, 'rgba(100, 80, 120, 0.15)');
            gradient.addColorStop(0.5, 'rgba(80, 60, 100, 0.08)');
            gradient.addColorStop(1, 'rgba(0, 0, 0, 0)');
            dustCtx.fillStyle = gradient;
            dustCtx.fillRect(0, 0, 128, 128);
            
            const dustTexture = new THREE.CanvasTexture(dustCanvas);
            const dustMaterial = new THREE.SpriteMaterial({
                map: dustTexture,
                transparent: true,
                opacity: 0.3,
                blending: THREE.NormalBlending,
                depthWrite: false
            });
            
            const dust = new THREE.Sprite(dustMaterial);
            const angle = Math.random() * Math.PI * 2;
            const distance = 2000 + Math.random() * 4000;
            dust.position.set(
                Math.cos(angle) * distance,
                (Math.random() - 0.5) * 3000,
                Math.sin(angle) * distance
            );
            dust.scale.set(400 + Math.random() * 600, 400 + Math.random() * 600, 1);
            
            scene.add(dust);
            dustClouds.push(dust);
        }

        // ==================== ASTEROID FIELD (More Distant) ====================
        const distantAsteroids = new THREE.Group();
        for (let i = 0; i < 300; i++) {
            const size = 2 + Math.random() * 8;
            const geometry = new THREE.IcosahedronGeometry(size, 0);
            const material = new THREE.MeshStandardMaterial({
                color: new THREE.Color().setHSL(0.1, 0.2, 0.15 + Math.random() * 0.2),
                roughness: 0.9,
                metalness: 0.1
            });
            
            const asteroid = new THREE.Mesh(geometry, material);
            const distance = 2000 + Math.random() * 2000;
            const angle = Math.random() * Math.PI * 2;
            
            asteroid.position.set(
                Math.cos(angle) * distance,
                (Math.random() - 0.5) * 500,
                Math.sin(angle) * distance
            );
            
            asteroid.rotation.set(
                Math.random() * Math.PI,
                Math.random() * Math.PI,
                Math.random() * Math.PI
            );
            
            asteroid.userData.rotationSpeed = {
                x: (Math.random() - 0.5) * 0.01,
                y: (Math.random() - 0.5) * 0.01,
                z: (Math.random() - 0.5) * 0.01
            };
            
            distantAsteroids.add(asteroid);
        }
        scene.add(distantAsteroids);

        // ==================== SHOOTING STARS / METEORS ====================
        const shootingStars = [];
        const MAX_SHOOTING_STARS = 5;

        class ShootingStar {
            constructor() {
                this.reset();
            }

            reset() {
                const angle = Math.random() * Math.PI * 2;
                const distance = 3000 + Math.random() * 2000;
                const height = (Math.random() - 0.5) * 2000;
                
                this.startPos = new THREE.Vector3(
                    Math.cos(angle) * distance,
                    height,
                    Math.sin(angle) * distance
                );

                this.direction = new THREE.Vector3(
                    -this.startPos.x + (Math.random() - 0.5) * 1000,
                    -this.startPos.y + (Math.random() - 0.5) * 500,
                    -this.startPos.z + (Math.random() - 0.5) * 1000
                ).normalize();

                this.speed = 15 + Math.random() * 25;
                this.life = 0;
                this.maxLife = 80 + Math.random() * 100;
                this.active = true;

                const trailLength = 50;
                const positions = new Float32Array(trailLength * 3);
                const opacities = new Float32Array(trailLength);
                
                for (let i = 0; i < trailLength; i++) {
                    positions[i * 3] = this.startPos.x;
                    positions[i * 3 + 1] = this.startPos.y;
                    positions[i * 3 + 2] = this.startPos.z;
                    opacities[i] = i / trailLength;
                }

                const geometry = new THREE.BufferGeometry();
                geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
                geometry.setAttribute('opacity', new THREE.BufferAttribute(opacities, 1));

                const material = new THREE.ShaderMaterial({
                    uniforms: {
                        color: { value: new THREE.Color(0xffffff) }
                    },
                    vertexShader: `
                        attribute float opacity;
                        varying float vOpacity;
                        void main() {
                            vOpacity = opacity;
                            gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
                            gl_PointSize = 3.0;
                        }
                    `,
                    fragmentShader: `
                        uniform vec3 color;
                        varying float vOpacity;
                        void main() {
                            gl_FragColor = vec4(color, vOpacity * 0.8);
                        }
                    `,
                    transparent: true,
                    blending: THREE.AdditiveBlending,
                    depthWrite: false
                });

                this.trail = new THREE.Points(geometry, material);
                scene.add(this.trail);

                const headGeometry = new THREE.SphereGeometry(2, 8, 8);
                const headMaterial = new THREE.MeshBasicMaterial({
                    color: 0xffffee,
                    transparent: true,
                    opacity: 0.9
                });
                this.head = new THREE.Mesh(headGeometry, headMaterial);
                scene.add(this.head);

                const glowGeometry = new THREE.SphereGeometry(5, 8, 8);
                const glowMaterial = new THREE.MeshBasicMaterial({
                    color: 0xaaccff,
                    transparent: true,
                    opacity: 0.3,
                    blending: THREE.AdditiveBlending
                });
                this.glow = new THREE.Mesh(glowGeometry, glowMaterial);
                scene.add(this.glow);

                this.currentPos = this.startPos.clone();
            }

            update() {
                if (!this.active) return;

                this.life++;
                
                if (this.life > this.maxLife) {
                    this.dispose();
                    this.reset();
                    return;
                }

                this.currentPos.addScaledVector(this.direction, this.speed);
                this.head.position.copy(this.currentPos);
                this.glow.position.copy(this.currentPos);

                const positions = this.trail.geometry.attributes.position.array;
                const trailLength = positions.length / 3;

                for (let i = trailLength - 1; i > 0; i--) {
                    positions[i * 3] = positions[(i - 1) * 3];
                    positions[i * 3 + 1] = positions[(i - 1) * 3 + 1];
                    positions[i * 3 + 2] = positions[(i - 1) * 3 + 2];
                }

                positions[0] = this.currentPos.x;
                positions[1] = this.currentPos.y;
                positions[2] = this.currentPos.z;

                this.trail.geometry.attributes.position.needsUpdate = true;

                const fadeProgress = this.life / this.maxLife;
                const opacity = 1 - fadeProgress;
                this.head.material.opacity = opacity * 0.9;
                this.glow.material.opacity = opacity * 0.3;
            }

            dispose() {
                scene.remove(this.trail);
                scene.remove(this.head);
                scene.remove(this.glow);
                if (this.trail.geometry) this.trail.geometry.dispose();
                if (this.trail.material) this.trail.material.dispose();
                if (this.head.geometry) this.head.geometry.dispose();
                if (this.head.material) this.head.material.dispose();
                if (this.glow.geometry) this.glow.geometry.dispose();
                if (this.glow.material) this.glow.material.dispose();
            }
        }

        for (let i = 0; i < MAX_SHOOTING_STARS; i++) {
            shootingStars.push(new ShootingStar());
        }

        setInterval(() => {
            if (Math.random() < 0.3) {
                const availableStar = shootingStars.find(s => !s.active);
                if (availableStar) {
                    availableStar.reset();
                }
            }
        }, 2000);

        // ==================== CONTROLS ====================
        let speedMultiplier = 1.0;
        let showOrbit = true;
        let showLabels = true;

        document.getElementById('zoom-in').addEventListener('click', () => {
            const direction = new THREE.Vector3();
            camera.getWorldDirection(direction);
            camera.position.addScaledVector(direction, 100);
            controls.target.addScaledVector(direction, 100);
        });

        document.getElementById('zoom-out').addEventListener('click', () => {
            const direction = new THREE.Vector3();
            camera.getWorldDirection(direction);
            camera.position.addScaledVector(direction, -100);
            controls.target.addScaledVector(direction, -100);
        });

        document.getElementById('reset-view').addEventListener('click', () => {
            camera.position.set(0, 500, 1000);
            controls.target.set(0, 0, 0);
            controls.update();
        });

        document.addEventListener('keydown', (e) => {
            const step = 50;
            switch(e.key) {
                case 'ArrowUp': case 'w': case 'W':
                    camera.position.y += step; break;
                case 'ArrowDown': case 's': case 'S':
                    camera.position.y -= step; break;
                case 'ArrowLeft': case 'a': case 'A':
                    camera.position.x -= step; break;
                case 'ArrowRight': case 'd': case 'D':
                    camera.position.x += step; break;
                case '+': case '=':
                    document.getElementById('zoom-in').click(); break;
                case '-': case '_':
                    document.getElementById('zoom-out').click(); break;
                case 'r': case 'R':
                    document.getElementById('reset-view').click(); break;
            }
        });

        document.getElementById('toggle-orbits').addEventListener('change', (e) => {
            showOrbit = e.target.checked;
            orbitLines.forEach(orbit => orbit.visible = showOrbit);
        });

        document.getElementById('toggle-labels').addEventListener('change', (e) => {
            showLabels = e.target.checked;
            labels.forEach(label => label.visible = showLabels);
        });

        document.getElementById('speed-slider').addEventListener('input', (e) => {
            speedMultiplier = parseFloat(e.target.value);
        });

        renderer.domElement.addEventListener('wheel', (e) => {
            e.preventDefault();
            const direction = new THREE.Vector3();
            camera.getWorldDirection(direction);
            
            if (e.deltaY < 0) {
                camera.position.addScaledVector(direction, 50);
            } else {
                camera.position.addScaledVector(direction, -50);
            }
        }, { passive: false });

        // ==================== RAYCASTING ====================
        const raycaster = new THREE.Raycaster();
        const mouse = new THREE.Vector2();

        window.addEventListener('click', (event) => {
            const rect = container.getBoundingClientRect();
            mouse.x = ((event.clientX - rect.left) / rect.width) * 2 - 1;
            mouse.y = -((event.clientY - rect.top) / rect.height) * 2 + 1;

            raycaster.setFromCamera(mouse, camera);
            const intersects = raycaster.intersectObjects(planetMeshes.map(p => p.mesh));

            if (intersects.length > 0) {
                const clickedPlanet = intersects[0].object;
                const info = clickedPlanet.userData.info || 'No information available';
                
                // Check if dark mode
                const isDark = document.documentElement.classList.contains('dark') || 
                               window.matchMedia('(prefers-color-scheme: dark)').matches;
                
                const textColor = isDark ? 'white' : '#1f2937';
                const subTextColor = isDark ? '#d1d5db' : '#6b7280';
                
                document.getElementById('planet-info').innerHTML = `
                    <p style="font-weight: 600; color: ${textColor}; margin-bottom: 0.25rem;">${clickedPlanet.userData.name}</p>
                    <p style="font-size: 0.75rem; color: ${subTextColor};">${info}</p>
                `;
            }
        });

        // ==================== ANIMATION ====================
        function animate() {
            requestAnimationFrame(animate);

            shootingStars.forEach(star => star.update());

            planetMeshes.forEach((p, index) => {
                p.angle += p.data.speed * speedMultiplier * 0.3;
                const x = Math.cos(p.angle) * p.data.distance;
                const z = Math.sin(p.angle) * p.data.distance;
                p.mesh.position.set(x, 0, z);
                p.label.position.set(x, p.data.size + 35, z);
                
                p.mesh.rotation.y += p.data.rotationSpeed * speedMultiplier;
                
                if (p.mesh.userData.atmosphere) {
                    const pulseScale = 1 + Math.sin(Date.now() * 0.001 + index) * 0.02;
                    p.mesh.userData.atmosphere.scale.set(pulseScale, pulseScale, pulseScale);
                }

                if (p.mesh.userData.clouds) {
                    p.mesh.userData.clouds.rotation.y += p.data.rotationSpeed * 0.7 * speedMultiplier;
                }
            });

            sun.rotation.y += 0.001 * speedMultiplier;
            asteroidGroup.rotation.y += 0.0002 * speedMultiplier;
            asteroidGroup.children.forEach(ast => {
                ast.rotation.x += ast.userData.rotationSpeed.x * speedMultiplier;
                ast.rotation.y += ast.userData.rotationSpeed.y * speedMultiplier;
                ast.rotation.z += ast.userData.rotationSpeed.z * speedMultiplier;
            });

            // Animate distant asteroids
            distantAsteroids.rotation.y += 0.00005 * speedMultiplier;
            distantAsteroids.children.forEach(ast => {
                ast.rotation.x += ast.userData.rotationSpeed.x * speedMultiplier;
                ast.rotation.y += ast.userData.rotationSpeed.y * speedMultiplier;
                ast.rotation.z += ast.userData.rotationSpeed.z * speedMultiplier;
            });

            // Rotate galaxies slowly
            galaxies.forEach(galaxy => {
                galaxy.material.rotation += galaxy.userData.rotationSpeed * speedMultiplier;
            });

            // Pulse pulsars
            const time = Date.now() * 0.001;
            pulsars.forEach(pulsar => {
                const pulse = Math.sin(time * pulsar.userData.pulseSpeed + pulsar.userData.pulsePhase);
                const scale = 1 + pulse * 0.3;
                pulsar.scale.setScalar(scale);
                pulsar.userData.glow.scale.setScalar(scale * 2);
                
                const opacity = 0.5 + pulse * 0.3;
                pulsar.material.opacity = opacity;
                pulsar.userData.glow.material.opacity = opacity * 0.2;
            });

            // Gentle drift for dust clouds
            dustClouds.forEach((dust, index) => {
                dust.position.x += Math.sin(time * 0.1 + index) * 0.1;
                dust.position.y += Math.cos(time * 0.15 + index) * 0.05;
            });

            controls.update();
            renderer.render(scene, camera);
        }

        animate();

        // ==================== RESIZE ====================
        window.addEventListener('resize', () => {
            camera.aspect = container.clientWidth / container.clientHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(container.clientWidth, container.clientHeight);
        });
    </script>
</x-app-layout>