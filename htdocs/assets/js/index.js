const panel = document.getElementById("panelReporte");
const panelManual = document.getElementById("panelManual");
const panelService = document.getElementById("panelService");
const prestamo = document.getElementById("accesorios");

// Panel Reporte
document.getElementById("Reporte").onclick = (e) => {
  e.preventDefault();
  panel.classList.add("activo");
};

document.getElementById("cerrar").onclick = () => {
  panel.classList.remove("activo");
};

// Panel Manual

document.getElementById("Manual").onclick = (e) => {
  e.preventDefault();
  panelManual.classList.add("activo");
};

document.getElementById("cerrarManual").onclick = () => {
  panelManual.classList.remove("activo");
};

// Panel Servicios

document.getElementById("service").onclick = (e) => {
  e.preventDefault();
  panelService.classList.add("activo");
};

document.getElementById("cerrarService").onclick = () => {
  panelService.classList.remove("activo");
};
