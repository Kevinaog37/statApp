<template>
  <div class="d-flex justify-content-center align-items-center h-100">
    <div class="main-container">
      <div class="row mb-4">
        <h2 class="text-center">Bienvenido a CEA-APP</h2>
      </div>
      <div class="row">
        <div class='col-12 col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-4 mb-3'>
          <div class="card-items p-3">Clases</div>
        </div>

        <div class='col-12 col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-4 mb-3'>
          <div class="card-items p-3">Desplazamientos</div>
        </div>

        <div class='col-12 col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-4 mb-3'>
          <div class="card-items p-3">Tanqueo</div>
        </div>
      </div>

      <div class="row">
        <div class='col-12 col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-4 mb-3'>
          <div class="card-items p-3">Revisión de autos</div>
        </div>

        <div class='col-12 col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-4 mb-3'>
          <div class="card-items p-3">Revisión de motos</div>
        </div>

        <div class='col-12 col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-4 mb-3'>
          <div class="card-items p-3">Mantenimiento</div>
        </div>
      </div>

      <div class="row">
        <div class='col-12 col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-4 mb-3'>
          <div class="card-items p-3">Aprendiz</div>
        </div>

        <div class='col-12 col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-4 mb-3'>
          <div class="card-items p-3">Gráficas</div>
        </div>

        <div class='col-12 col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-4 mb-3'>
          <div class="card-items p-3">Agendamiento</div>
        </div>
      </div>

    </div>
  </div>
</template>
<style>
.main-container {
  min-width: 50dvw;
  margin-bottom:20dvh;
}

.card-items {
  box-shadow: 0px 0px 1rem rgb(204, 204, 204);
  border-radius: 0.25rem;
  cursor: pointer;
}

.card-items:hover{
  box-shadow: 0px 0px 1rem rgb(0, 117, 59);
  border-radius: 0.25rem;
  cursor: pointer;
}
</style>