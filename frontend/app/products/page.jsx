import ProductList from "@/components/ProductList";

export default async function ProductsPage() {
  const res = await fetch("http://127.0.0.1:8000/api/products", {
    cache: "no-store",
  });

  const products = await res.json();

  return (
    <div className="p-6 max-w-2xl mx-auto">
      <h1 className="text-2xl font-bold mb-4">Lista de productos</h1>

      <a
        href="/products/create"
        className="inline-block mb-4 bg-green-600 text-white px-4 py-2 rounded"
      >
        Crear nuevo producto
      </a>

      {products.length === 0 ? (
        <p>No hay productos aún.</p>
      ) : (
        <ProductList products={products} />
      )}
    </div>
  );
}