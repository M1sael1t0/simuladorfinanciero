<!-- Toast / Alert Banner -->
<div id="toastBanner" class="hidden fixed top-8 inset-x-0 mx-auto z-[100] w-[90%] max-w-lg bg-slate-900 text-white px-5 py-4 rounded-2xl shadow-2xl border border-slate-700 flex items-center gap-3 toast-anim">
  <span id="toastIcon" class="text-amber-400 font-extrabold text-2xl leading-none">!</span>
  <div class="flex-1 text-sm sm:text-base font-medium" id="toastMessage">Mensaje del sistema</div>
  <button id="btnCloseToast" type="button" onclick="hideToast()" class="text-slate-400 hover:text-white text-lg font-bold px-2 transition-colors">✕</button>
</div>

<!-- Reset Confirmation Modal -->
<div id="resetModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
  <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
    <h3 class="text-lg font-bold text-slate-900">¿Reiniciar el proyecto actual?</h3>
    <p class="text-sm text-slate-600 mt-2">
      Se limpiarán los campos capturados o podrás volver a cargar los valores de ejemplo de la plantilla InnovaTecNM.
    </p>
    <div class="mt-5 flex items-center justify-end gap-2">
      <button id="btnCancelReset" type="button" onclick="closeResetModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
        Cancelar
      </button>
      <button id="btnConfirmEmpty" type="button" onclick="resetToBlank()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-rose-600 hover:bg-rose-700 text-white">
        Limpiar todo (En blanco)
      </button>
    </div>
  </div>
</div>

<!-- Modal de Perfil de Usuario -->
<div id="modalPerfil" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
  <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
    <div class="flex justify-between items-center mb-4 border-b border-slate-100 pb-3">
      <h3 class="text-lg font-bold text-slate-900">Configuración de Cuenta</h3>
      <button onclick="cerrarModalPerfil()" class="text-slate-400 hover:text-rose-500 font-bold">✕</button>
    </div>
    
    <form id="formPerfil" action="{{ route('profile.update') }}" onsubmit="actualizarPerfil(event)" class="space-y-4">
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Nombre Completo</label>
        <input type="text" id="perfilNombre" required class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-blue-600 outline-none text-sm" value="{{ auth()->user()?->name ?? '' }}">
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Correo Electrónico</label>
        <input type="email" id="perfilCorreo" required class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-blue-600 outline-none text-sm" value="{{ auth()->user()?->email ?? '' }}">
      </div>
      <div class="p-3 bg-amber-50 border border-amber-200 rounded-lg">
        <label class="block text-xs font-bold text-amber-900 mb-1">Nueva Contraseña</label>
        <input type="password" id="perfilPassword" minlength="8" placeholder="Déjalo en blanco si no quieres cambiarla" class="w-full px-3 py-2 rounded-lg border border-amber-300 outline-none text-sm">
      </div>
      
      <div class="mt-5 flex items-center justify-end gap-2 pt-2">
        <button type="button" onclick="cerrarModalPerfil()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Cancelar</button>
        <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-blue-700 hover:bg-blue-800 text-white shadow-md">Guardar Cambios</button>
      </div>
    </form>
  </div>
</div>