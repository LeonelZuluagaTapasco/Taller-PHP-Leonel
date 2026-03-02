<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Taller Completo - Leonel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-6 font-sans">
    <div class="max-w-6xl mx-auto">
        
        <div class="bg-gradient-to-r from-indigo-600 to-blue-500 text-white p-8 rounded-2xl shadow-lg mb-8">
            <h1 class="text-3xl font-black italic">TALLER PHP Leonel Zuluaga Tapasco</h1>
            <p class="opacity-90 mt-1"><?php echo $fecha; ?></p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
            <div class="bg-white p-6 rounded-xl shadow border-b-4 border-emerald-500">
                <h3 class="text-gray-500 uppercase text-xs font-bold tracking-wider">Salario Neto Mensual</h3>
                <p class="text-2xl font-bold text-emerald-600">$<?php echo number_format($miSalario, 0, ',', '.'); ?></p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow border-b-4 border-blue-500">
                <h3 class="text-gray-500 uppercase text-xs font-bold tracking-wider">Proyección de Inversión</h3>
                <p class="text-2xl font-bold text-blue-600">$<?php echo number_format($miAhorro, 2); ?></p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-md overflow-hidden mb-8">
            <div class="bg-gray-800 p-4 text-white font-bold">Promedios por Carrera</div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <?php foreach($promedios as $carrera => $prom): ?>
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <span class="text-xs text-gray-400 block uppercase"><?php echo $carrera; ?></span>
                        <span class="text-xl font-bold text-indigo-600"><?php echo number_format($prom, 2); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            
            <div class="bg-red-50 border-l-4 border-red-500 p-6 rounded-xl shadow-sm">
                <div class="flex items-center">
                    <span class="text-2xl mr-3"></span>
                    <div>
                        <h3 class="text-red-800 font-bold uppercase text-xs">Carrera con Mayor Dificultad</h3>
                        <p class="text-red-700 text-lg">
                            <strong><?php echo $carreraMasDificil; ?></strong> 
                            con un promedio de <span class="font-black"><?php echo number_format($promedioMasBajo, 2); ?></span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-md border-t-4 border-indigo-500">
                <h3 class="text-indigo-800 font-bold mb-4 flex items-center">
                    <span class="mr-2"></span> Estudiantes por encima del promedio
                </h3>
                <div class="space-y-3">
                    <?php if(empty($estudiantesSobresalientes)): ?>
                        <p class="text-gray-400 text-sm italic">No hay estudiantes que superen el promedio.</p>
                    <?php else: ?>
                        <?php foreach($estudiantesSobresalientes as $sob): ?>
                        <div class="flex justify-between items-center bg-indigo-50 p-2 rounded-lg">
                            <div>
                                <p class="font-bold text-indigo-900 text-sm"><?php echo $sob['nombre']; ?></p>
                                <p class="text-[10px] text-indigo-400 uppercase"><?php echo $sob['carrera']; ?></p>
                            </div>
                            <span class="bg-white text-indigo-600 font-black px-3 py-1 rounded shadow-sm">
                                <?php echo $sob['nota']; ?>
                            </span>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

        </div>



        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <div class="lg:col-span-1 space-y-4">
                <div class="bg-orange-500 text-white p-6 rounded-2xl shadow-md">
                    <h3 class="font-bold">Total Recaudado</h3>
                    <p class="text-3xl font-black">$<?php echo number_format($costoTotalEntregados, 0, ',', '.'); ?></p>
                    <p class="text-sm opacity-80 mt-2">Solo envíos "Entregado"</p>
                </div>
                <div class="bg-purple-600 text-white p-6 rounded-2xl shadow-md">
                    <h3 class="font-bold">Ciudad con mayor peso</h3>
                    <p class="text-2xl font-black uppercase"><?php echo $ciudadMasPesada; ?></p>
                </div>
                <div class="bg-emerald-600 text-white p-6 rounded-2xl shadow-md border-b-4 border-emerald-800">
                    <h3 class="font-bold uppercase text-xs opacity-80">Transportista Estrella 🚚</h3>
                    <p class="text-xl font-black uppercase"><?php echo $mejorTransportista; ?></p>
                    <p class="text-xs mt-1 italic"><?php echo $maxEntregas; ?> entregas exitosas</p>
                </div>
            </div>

            

            <div class="lg:col-span-2 bg-white rounded-2xl shadow-md overflow-hidden">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="p-4">ID</th>
                            <th class="p-4">Destino</th>
                            <th class="p-4">Peso</th>
                            <th class="p-4">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($envios as $env): ?>
                        <tr class="border-b hover:bg-slate-50">
                            <td class="p-4 font-mono text-xs"><?php echo $env['id']; ?></td>
                            <td class="p-4 font-bold"><?php echo $env['ciudad']; ?></td>
                            <td class="p-4"><?php echo $env['peso']; ?> kg</td>
                            <td class="p-4">
                                <span class="px-2 py-1 rounded text-[10px] font-bold uppercase <?php echo ($env['estado']=='Entregado') ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'; ?>">
                                    <?php echo $env['estado']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>

    </div>
</body>
</html>