<form action="#" method="POST" class="space-y-6">

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
        <input type="text"
                value="Usuario Demo"
                class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <input type="email"
                value="usuario@email.com"
                class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Contraseña</label>
        <input type="password"
                placeholder="********"
                class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Rol</label>
        <select class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
            <option>Administrador</option>
            <option>Empleado</option>
            <option>Cliente</option>
        </select>
    </div>

    <div class="flex justify-end gap-4 pt-4">
        <a href="{{ route('users.index') }}"
            class="border border-gray-300 hover:bg-gray-50 px-5 py-2 rounded-lg text-sm">
            Cancelar
        </a>

        <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg text-sm">
            Guardar Usuario
        </button>
    </div>

</form>