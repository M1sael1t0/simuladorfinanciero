<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Simulador Financiero InnovaTecNM</title>
  @vite('resources/css/app.css')
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('estilos.css') }}">
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900">

  <!-- CABECERA PRINCIPAL Y MODALES -->
  @include('layout.header')
  @include('layout.modales')

  <!-- CONTENEDOR PRINCIPAL DEL SIMULADOR -->
  <main class="flex-1 max-w-7xl w-full mx-auto px-4 py-6">

    <!-- PORTADA DE INICIO (Se oculta al iniciar) -->
    @include('etapas.portada')

    <!-- ÁREA DE TRABAJO DEL WIZARD (Etapas y Dashboard) -->
    <div id="wizardWorkspace" class="hidden grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      
      <!-- Columna Izquierda: Formularios de Etapas -->
      <div class="lg:col-span-8 space-y-6">
        @include('etapas.etapas_wizard')
      </div>

      <!-- Columna Derecha: Dashboard Lateral -->
      @include('etapas.dashboard')

    </div>
  </main>

  <!-- CARGA DE SCRIPTS MODULARES (POO) -->
  <script src="{{ asset('js/SimuladorData.js') }}"></script>
  <script src="{{ asset('js/MotorFinanciero.js') }}"></script>
  <script src="{{ asset('js/SimuladorUI.js') }}"></script>

<script>
    document.addEventListener("DOMContentLoaded", () => {
      window.app = new SimuladorUI();
    });
  </script>
</body>
</html>