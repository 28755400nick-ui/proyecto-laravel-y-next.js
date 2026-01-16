"use client";

import DeleteButton from "@/components/DeleteButton";

export default function ProductList({ products }) {
  return (
    <ul className="space-y-2">
      {products.map((p) => (
        <li
          key={p.id}
          className="border p-4 rounded flex justify-between items-center"
        >
          <div>
            <p className="font-semibold">{p.name}</p>
            <p className="text-sm text-gray-600">
              ${p.price} - Stock: {p.stock}
            </p>
          </div>

          <div className="flex space-x-3">
            <a
              href={`/products/edit/${p.id}`}
              className="text-blue-600 underline text-sm"
            >
              Editar
            </a>

            <DeleteButton id={p.id} />
          </div>
        </li>
      ))}
    </ul>
  );
}