<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StayFlow Elite | Propiedades Premium</title>
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>

    <div class="container">
        <header>
            <div style="display: flex; align-items: center; gap: 15px;">
                <div class="logo-icon">
                    <i class="fas fa-house-chimney-window fa-lg" style="color: white;"></i>
                </div>
                <div>
                    <h2 style="font-weight: 800; letter-spacing: -1px; margin: 0;">StayFlow <span style="font-weight: 300; opacity: 0.8;">Elite</span></h2>
                    <p style="font-size: 0.65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin: 0; color: var(--accent);">Minty Host Premium Partner</p>
                </div>
            </div>
            <div id="result-count"><i class="fas fa-spinner fa-spin"></i> Sincronizando inventario...</div>
        </header>

        <div style="display: grid; grid-template-columns: 350px 1fr; gap: 2.5rem; align-items: start;">
            
            <aside>
                <div class="card" style="padding: 1.5rem; margin-bottom: 2rem;">
                    <h3 style="margin-bottom: 1.2rem; font-size: 1.1rem;"><i class="fas fa-sliders" style="color: var(--accent);"></i> Filtros de Búsqueda</h3>
                    <div style="display: flex; flex-direction: column; gap: 5px;">
                        <label style="font-size: 0.75rem; font-weight: 800; color: var(--text-dim); text-transform: uppercase;">Seleccionar Ciudad</label>
                        <select id="city-filter" onchange="loadProperties()">
                            <option value="">🌍 Toda España (60+ Destinos)</option>
                            <optgroup label="Grandes Capitales">
                                <option value="Madrid">Madrid</option>
                                <option value="Barcelona">Barcelona</option>
                                <option value="Valencia">Valencia</option>
                                <option value="Sevilla">Sevilla</option>
                                <option value="Málaga">Málaga</option>
                                <option value="Bilbao">Bilbao</option>
                            </optgroup>
                            <optgroup label="Islas">
                                <option value="Ibiza">Ibiza</option>
                                <option value="Mallorca">Mallorca</option>
                                <option value="Tenerife">Tenerife</option>
                                <option value="Lanzarote">Lanzarote</option>
                                <option value="Formentera">Formentera</option>
                            </optgroup>
                        </select>
                    </div>
                </div>

                <div class="card" style="padding: 1.5rem;">
                    <h3 style="margin-bottom: 1.2rem; font-size: 1.1rem;"><i class="fas fa-circle-plus" style="color: var(--primary);"></i> Nueva Propiedad</h3>
                    <form id="property-form">
                        <input type="text" id="title" placeholder="Título (ej: Ático en Gran Vía)" required>
                        <input type="text" id="city" placeholder="Ciudad" required>
                        <input type="text" id="address" placeholder="Dirección Real" required>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <input type="number" id="price_per_night" placeholder="Precio €">
                            <input type="number" id="capacity" placeholder="Capacidad">
                        </div>
                        <textarea id="description" placeholder="Descripción técnica del inmueble..." rows="3"></textarea>
                        <button type="submit" class="btn-manage" style="background: linear-gradient(135deg, var(--secondary), var(--primary));">
                            <i class="fas fa-cloud-arrow-up"></i> Registrar en Sistema
                        </button>
                    </form>
                </div>
            </aside>

            <main id="properties-grid" class="properties-grid">
                </main>
        </div>
    </div>

    <div id="edit-modal" style="display:none;" class="modal-overlay">
        <div class="card" style="width: 100%; max-width: 450px; padding: 2.5rem;">
            <h3 style="margin-bottom: 1.5rem;"><i class="fas fa-pen-to-square"></i> Gestionar Alojamiento</h3>
            <input type="hidden" id="edit-id">
            <div style="display: flex; flex-direction: column; gap: 15px;">
                <div>
                    <label style="font-size: 0.75rem; font-weight: 800; color: var(--text-dim);">TÍTULO PÚBLICO</label>
                    <input type="text" id="edit-title" style="margin-top: 5px;">
                </div>
                <div>
                    <label style="font-size: 0.75rem; font-weight: 800; color: var(--text-dim);">PRECIO POR NOCHE (€)</label>
                    <input type="number" id="edit-price" style="margin-top: 5px;">
                </div>
                <div style="display: flex; gap: 10px; margin-top: 10px;">
                    <button onclick="saveEdit()" class="btn-manage">Guardar Cambios</button>
                    <button onclick="closeModal()" class="btn-manage" style="background: rgba(255,255,255,0.1);">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Función Maestra: Cargar Propiedades
        async function loadProperties() {
            const city = document.getElementById('city-filter').value;
            const url = city ? `/api/properties?city=${encodeURIComponent(city)}` : '/api/properties';
            
            try {
                const response = await fetch(url);
                const properties = await response.json();
                const grid = document.getElementById('properties-grid');
                const countBadge = document.getElementById('result-count');
                
                grid.innerHTML = '';
                countBadge.innerHTML = `<i class="fas fa-check-double"></i> ${properties.length} Propiedades encontradas`;

                if(properties.length === 0) {
                    grid.innerHTML = `<div style="grid-column: 1/-1; text-align: center; padding: 5rem; opacity: 0.5;">
                        <i class="fas fa-folder-open fa-3x"></i><br><br>No hay alojamientos disponibles en esta ubicación.
                    </div>`;
                    return;
                }

                properties.forEach(prop => {
                    // IMAGEN RANDOM ÚNICA POR ID
                    const randomPhoto = `https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=600&q=80&sig=${prop.id}`;

                    grid.innerHTML += `
                        <article class="card">
                            <div class="card-image" style="background-image: url('${randomPhoto}')">
                                <span class="city-tag"><i class="fas fa-location-dot"></i> ${prop.city}</span>
                            </div>
                            <div class="card-content">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                    <span class="price">${prop.price_per_night}.00€<small>/noche</small></span>
                                    <div style="display: flex; gap: 8px;">
                                        <span class="capacity-tag"><i class="fas fa-users"></i> ${prop.capacity}</span>
                                    </div>
                                </div>
                                <h3 class="property-title">${prop.title}</h3>
                                <p class="address-text"><i class="fas fa-map-pin"></i> ${prop.address}</p>
                                <p class="description-text">${prop.description}</p>
                                
                                <div class="card-actions">
                                    <button onclick="openEditModal(${prop.id})" class="btn-edit">
                                        <i class="fas fa-cog"></i> GESTIONAR
                                    </button>
                                    <button onclick="deleteProperty(${prop.id})" class="btn-delete">
                                        <i class="fas fa-trash-can"></i>
                                    </button>
                                </div>
                            </div>
                        </article>
                    `;
                });
            } catch (error) {
                console.error("Error en la carga:", error);
            }
        }

        // Crear Propiedad
        document.getElementById('property-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const data = {
                title: document.getElementById('title').value,
                city: document.getElementById('city').value,
                address: document.getElementById('address').value,
                price_per_night: document.getElementById('price_per_night').value,
                capacity: document.getElementById('capacity').value,
                description: document.getElementById('description').value
            };

            await fetch('/api/properties', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });

            document.getElementById('property-form').reset();
            loadProperties();
        });

        // Borrar Propiedad
        async function deleteProperty(id) {
            if (confirm('¿Deseas eliminar este registro permanentemente?')) {
                await fetch(`/api/properties/${id}`, { method: 'DELETE' });
                loadProperties();
            }
        }

        // Editar Propiedad
        async function openEditModal(id) {
            const response = await fetch('/api/properties');
            const props = await response.json();
            const p = props.find(x => x.id === id);
            
            document.getElementById('edit-id').value = p.id;
            document.getElementById('edit-title').value = p.title;
            document.getElementById('edit-price').value = p.price_per_night;
            document.getElementById('edit-modal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('edit-modal').style.display = 'none';
        }

        async function saveEdit() {
            const id = document.getElementById('edit-id').value;
            const data = {
                title: document.getElementById('edit-title').value,
                price_per_night: document.getElementById('edit-price').value
            };

            await fetch(`/api/properties/${id}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });

            closeModal();
            loadProperties();
        }

        // Carga inicial
        loadProperties();
    </script>
</body>
</html>