function eliminarAlumno(id) {
  if (confirm("¿Estás seguro de que deseas eliminar este alumno?")) {
    const formData = new FormData();
    formData.append("id", id);

    fetch("../index.php?action=delete", {
      method: "POST",
      body: formData,
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          location.reload();
        } else {
          alert("Error: " + data.message);
        }
      })
      .catch((error) => console.error("Error:", error));
  }
}
