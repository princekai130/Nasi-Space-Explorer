<x-app-layout>
    <div id="solar-system-page" style="position: relative; width: 100%; min-height: 100vh; overflow: hidden; background: #000000;">
        
        <!-- Zoom Controls -->
        <div id="zoom-controls" style="position: absolute; top: 20px; left: 20px; z-index: 10; display: flex; flex-direction: column; gap: 10px;">
            <button class="zoom-btn" id="zoom-in" title="Zoom In">+</button>
            <button class="zoom-btn" id="zoom-out" title="Zoom Out">−</button>
            <button class="zoom-btn" id="reset-view" title="Reset View">⟲</button>
        </div>

        <!-- Info Panel -->
        <div id="info-panel" style="position: absolute; top: 20px; right: 20px; z-index: 10;">
            <h2 style="font-size: 1.25rem; font-weight: bold; margin-bottom: 0.5rem; background: linear-gradient(to right, #22d3ee, #3b82f6); -webkit-background-clip: text; background-clip: text; color: transparent;">
                Galactic Explorer Ultra
            </h2>
            <div id="planet-info" style="font-size: 0.875rem; color: #d1d5db; margin-top: 0.75rem;">
                <p style="font-weight: 600; color: white; margin-bottom: 0.25rem;">The Sun</p>
                <p style="font-size: 0.75rem;">Temperature: 5,778 K</p>
                <p style="font-size: 0.75rem;">Mass: 1.989 × 10³⁰ kg</p>
                <p style="font-size: 0.75rem; margin-top: 0.5rem;">Explore our solar system with realistic lighting and physically accurate planet rendering.</p>
            </div>
        </div>

        <!-- Controls -->
        <div id="controls" style="position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%); z-index: 10;">
            <label class="control-label">
                <input type="checkbox" id="toggle-orbits" checked> Show Orbits
            </label>
            <label class="control-label">
                <input type="checkbox" id="toggle-labels" checked> Show Labels
            </label>
            <label class="control-label">
                Speed: <input type="range" id="speed-slider" min="0" max="3" step="0.1" value="1">
            </label>
        </div>

        <!-- Three.js Container -->
        <div id="three-container" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 1;"></div>
    </div>

    <style>
        #info-panel {
            background: rgba(0, 0, 0, 0.85);
            -webkit-backdrop-filter: blur(10px);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            padding: 20px;
            color: white;
            max-width: 300px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
        }
        
        #controls {
            background: rgba(0, 0, 0, 0.85);
            -webkit-backdrop-filter: blur(10px);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            padding: 15px 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .zoom-btn {
            width: 45px;
            height: 45px;
            background: rgba(0, 0, 0, 0.85);
            -webkit-backdrop-filter: blur(10px);
            backdrop-filter: blur(10px);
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
        
        .zoom-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.4);
            transform: scale(1.05);
        }
        
        .zoom-btn:active {
            transform: scale(0.95);
        }
        
        .control-label {
            color: white;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            user-select: none;
        }
        
        input[type="checkbox"] {
            cursor: pointer;
            width: 16px;
            height: 16px;
        }
        
        input[type="range"] {
            cursor: pointer;
            width: 120px;
        }
        
        @media (max-width: 768px) {
            #info-panel {
                top: 10px;
                right: 10px;
                max-width: 250px;
                padding: 15px;
                font-size: 12px;
            }
            
            #controls {
                bottom: 10px;
                padding: 10px 15px;
                font-size: 12px;
            }
            
            #zoom-controls {
                top: 10px;
                left: 10px;
            }
            
            .zoom-btn {
                width: 40px;
                height: 40px;
                font-size: 20px;
            }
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
        scene.background = new THREE.Color(0x000000); // Pure black for better star visibility
        scene.fog = new THREE.FogExp2(0x000000, 0.00012); // Darker fog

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
            color: 0xffcc77 // More natural sun color
        });
        const sun = new THREE.Mesh(sunGeometry, sunMaterial);
        scene.add(sun);

        // Sun corona layers - more subtle and realistic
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
            size: 2.5, // Bigger stars
            vertexColors: true,
            transparent: true,
            opacity: 1.0, // Full opacity for clearer visibility
            sizeAttenuation: true
        });

        const stars = new THREE.Points(starGeometry, starMaterial);
        scene.add(stars);

        // ==================== SHOOTING STARS / METEORS ====================
        const shootingStars = [];
        const MAX_SHOOTING_STARS = 5;

        class ShootingStar {
            constructor() {
                this.reset();
            }

            reset() {
                // Random starting position far from center
                const angle = Math.random() * Math.PI * 2;
                const distance = 3000 + Math.random() * 2000;
                const height = (Math.random() - 0.5) * 2000;
                
                this.startPos = new THREE.Vector3(
                    Math.cos(angle) * distance,
                    height,
                    Math.sin(angle) * distance
                );

                // Direction towards center with some randomness
                this.direction = new THREE.Vector3(
                    -this.startPos.x + (Math.random() - 0.5) * 1000,
                    -this.startPos.y + (Math.random() - 0.5) * 500,
                    -this.startPos.z + (Math.random() - 0.5) * 1000
                ).normalize();

                this.speed = 15 + Math.random() * 25; // Variable speed
                this.life = 0;
                this.maxLife = 80 + Math.random() * 100;
                this.active = true;

                // Create trail geometry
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

                // Custom shader material for trail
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

                // Head of meteor (bright point)
                const headGeometry = new THREE.SphereGeometry(2, 8, 8);
                const headMaterial = new THREE.MeshBasicMaterial({
                    color: 0xffffee,
                    transparent: true,
                    opacity: 0.9
                });
                this.head = new THREE.Mesh(headGeometry, headMaterial);
                scene.add(this.head);

                // Glow around head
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

                // Update position
                this.currentPos.addScaledVector(this.direction, this.speed);

                // Update head position
                this.head.position.copy(this.currentPos);
                this.glow.position.copy(this.currentPos);

                // Update trail
                const positions = this.trail.geometry.attributes.position.array;
                const trailLength = positions.length / 3;

                // Shift trail positions
                for (let i = trailLength - 1; i > 0; i--) {
                    positions[i * 3] = positions[(i - 1) * 3];
                    positions[i * 3 + 1] = positions[(i - 1) * 3 + 1];
                    positions[i * 3 + 2] = positions[(i - 1) * 3 + 2];
                }

                // Set newest position
                positions[0] = this.currentPos.x;
                positions[1] = this.currentPos.y;
                positions[2] = this.currentPos.z;

                this.trail.geometry.attributes.position.needsUpdate = true;

                // Fade out as life progresses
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

        // Create initial shooting stars
        for (let i = 0; i < MAX_SHOOTING_STARS; i++) {
            shootingStars.push(new ShootingStar());
        }

        // Randomly spawn new shooting stars
        setInterval(() => {
            if (Math.random() < 0.3) { // 30% chance every interval
                const availableStar = shootingStars.find(s => !s.active);
                if (availableStar) {
                    availableStar.reset();
                }
            }
        }, 2000); // Check every 2 seconds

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
                document.getElementById('planet-info').innerHTML = `
                    <p style="font-weight: 600; color: white; margin-bottom: 0.25rem;">${clickedPlanet.userData.name}</p>
                    <p style="font-size: 0.75rem; color: #d1d5db;">${info}</p>
                `;
            }
        });

        // ==================== ANIMATION ====================
        function animate() {
            requestAnimationFrame(animate);

            // Update shooting stars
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