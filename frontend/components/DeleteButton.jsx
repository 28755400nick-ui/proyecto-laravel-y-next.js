"use client";

export default function DeleteButton({ id }) {
  const handleDelete = async () => {
    await fetch(`http://127.0.0.1:8000/api/products/${id}`, {
      method: "DELETE",
    });

    window.location.reload();
  };

  return (
    <button
      onClick={handleDelete}
      className="text-red-600 underline text-sm cursor-pointer hover:text-red-800"
    >
      Eliminar
    </button>
  );
}