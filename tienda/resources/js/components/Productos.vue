<template>
  <div class="container">
    <h1>Tienda - Productos</h1>

    <!-- Tabla de productos -->
    <section>
      <h2>Listado de Productos</h2>
      <p v-if="cargando">Cargando productos...</p>
      <table v-else-if="productos.length">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Categoría</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="p in productos" :key="p.id">
            <td>{{ p.id }}</td>
            <td>{{ p.nombre }}</td>
            <td>{{ p.descripcion }}</td>
            <td>${{ Number(p.precio).toFixed(2) }}</td>
            <td :class="{ 'stock-bajo': p.stock <= 5 }">{{ p.stock }}</td>
            <td>{{ p.categoria }}</td>
          </tr>
        </tbody>
      </table>
    </section>

    <!-- Formulario de venta -->
    <section>
      <h2>Registrar Venta</h2>
      <form @submit.prevent="registrarVenta">
        <div>
          <label for="producto">Producto:</label>
          <select id="producto" v-model="venta.producto_id" required>
            <option value="" disabled>Seleccione un producto</option>
            <option v-for="p in productos" :key="p.id" :value="p.id" :disabled="p.stock === 0">
              {{ p.nombre }} — Stock: {{ p.stock }}
            </option>
          </select>
        </div>
        <div>
          <label for="cantidad">Cantidad:</label>
          <input id="cantidad" type="number" v-model.number="venta.cantidad" min="1" required />
        </div>
        <button type="submit" :disabled="enviando">
          {{ enviando ? 'Registrando...' : 'Registrar Venta' }}
        </button>
      </form>

      <p v-if="mensaje" :class="{ error: esError }">{{ mensaje }}</p>
    </section>

    <!-- Historial de ventas -->
    <section v-if="ventas.length">
      <h2>Historial de Ventas</h2>
      <table>
        <thead>
          <tr>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Total</th>
            <th>Fecha</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="v in ventas" :key="v.id">
            <td>{{ v.producto.nombre }}</td>
            <td>{{ v.cantidad }}</td>
            <td>${{ Number(v.total).toFixed(2) }}</td>
            <td>{{ new Date(v.created_at).toLocaleString('es-ES') }}</td>
          </tr>
        </tbody>
      </table>
    </section>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'Productos',
  data() {
    return {
      productos: [],
      ventas: [],
      venta: { producto_id: '', cantidad: 1 },
      mensaje: '',
      esError: false,
      cargando: true,
      enviando: false,
    };
  },
  mounted() {
    this.cargarDatos();
  },
  methods: {
    async cargarDatos() {
      this.cargando = true;
      const [resProductos, resVentas] = await Promise.all([
        axios.get('/api/productos'),
        axios.get('/api/ventas'),
      ]);
      this.productos = resProductos.data;
      this.ventas = resVentas.data;
      this.cargando = false;
    },
    async registrarVenta() {
      this.enviando = true;
      this.mensaje = '';
      try {
        const res = await axios.post('/api/ventas', this.venta);
        // Actualizar stock del producto en la lista local
        const producto = this.productos.find(p => p.id === this.venta.producto_id);
        if (producto) producto.stock -= this.venta.cantidad;
        // Agregar al historial
        this.ventas.unshift(res.data);
        this.mensaje = `Venta registrada: ${this.venta.cantidad} x ${producto.nombre}`;
        this.esError = false;
        this.venta = { producto_id: '', cantidad: 1 };
      } catch (err) {
        this.mensaje = err.response?.data?.message ?? 'Error al registrar la venta.';
        this.esError = true;
      } finally {
        this.enviando = false;
      }
    },
  },
};
</script>

<style scoped>
.container {
  max-width: 900px;
  margin: 0 auto;
  padding: 24px;
  font-family: Arial, sans-serif;
}

h1 {
  color: #222;
  border-bottom: 3px solid #e74c3c;
  padding-bottom: 10px;
  margin-bottom: 20px;
}

h2 {
  color: #444;
  margin-top: 32px;
  margin-bottom: 10px;
}

section {
  margin-bottom: 40px;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th, td {
  border: 1px solid #ddd;
  padding: 10px 14px;
  text-align: left;
}

th {
  background-color: #e74c3c;
  color: white;
}

tr:nth-child(even) td {
  background-color: #f9f9f9;
}

.stock-bajo {
  color: #e74c3c;
  font-weight: bold;
}

form div {
  margin-bottom: 14px;
}

label {
  display: block;
  margin-bottom: 4px;
  font-weight: bold;
  color: #333;
}

select, input[type="number"] {
  width: 100%;
  padding: 9px;
  border: 1px solid #ccc;
  border-radius: 4px;
  font-size: 14px;
}

button[type="submit"] {
  background-color: #e74c3c;
  color: white;
  border: none;
  padding: 10px 24px;
  border-radius: 4px;
  cursor: pointer;
  font-size: 14px;
}

button[type="submit"]:hover:not(:disabled) {
  background-color: #c0392b;
}

button[type="submit"]:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

p {
  margin-top: 12px;
  font-weight: bold;
  color: #27ae60;
}

p.error {
  color: #e74c3c;
}
</style>
