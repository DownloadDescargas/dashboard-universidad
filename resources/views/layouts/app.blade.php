<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            
            <main>
                {{ $slot }}
            </main>

        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
        
        <script>
            // FUNCION INTELIGENTE: Detecta y ajusta los elementos automaticamente
            async function generarPDFReporteCompleto(nombreModulo) {
                // 1. BLOQUEO DE SEGURIDAD PARA CUENTAS DE USUARIO
                const userRole = "{{ auth()->user()->role }}";
                if (userRole !== 'admin') {
                    alert("Esta función solo está disponible para cuentas de administrador.");
                    return;
                }

                // 2. BLOQUEO DE SEGURIDAD: Verificar si existen graficas en pantalla
                const canvases = document.querySelectorAll('canvas');
                if (canvases.length === 0) {
                    alert("No hay datos cargados para exportar. Por favor sube el archivo con los datos primero.");
                    return;
                }

                // 3. Control de estado del boton
                const btn = event.currentTarget || document.activeElement;
                let textoOriginal = "Reporte General PDF";
                if(btn && btn.innerText) {
                    textoOriginal = btn.innerText;
                    btn.innerText = "Generando PDF...";
                    btn.disabled = true;
                }

                try {
                    const { jsPDF } = window.jspdf;
                    const pdf = new jsPDF('p', 'mm', 'a4');
                    const margin = 15;
                    const usableWidth = pdf.internal.pageSize.getWidth() - (margin * 2);
                    let cursorY = margin;

                    // 4. Encabezado principal del Documento
                    pdf.setFont("helvetica", "bold");
                    pdf.setFontSize(22);
                    pdf.setTextColor(30, 41, 59);
                    pdf.text("Reporte Estadistico: " + nombreModulo, margin, cursorY + 8);

                    pdf.setFont("helvetica", "normal");
                    pdf.setFontSize(10);
                    pdf.setTextColor(100, 116, 139);
                    pdf.text("Documento generado el: " + new Date().toLocaleDateString(), margin, cursorY + 14);
                    cursorY += 25;

                    // 5. Capturar Tarjetas de Numeros Superiores
                    const bloqueTarjetas = document.getElementById('tarjetas-resumen') || document.querySelector('.text-3xl')?.closest('.grid') || document.querySelector('.grid.grid-cols-1.md\\:grid-cols-4');
                    if (bloqueTarjetas) {
                        const canvasTarjetas = await html2canvas(bloqueTarjetas, { scale: 2, backgroundColor: '#f3f4f6' });
                        const imgTarjetas = canvasTarjetas.toDataURL('image/jpeg', 1.0);
                        const ratio = canvasTarjetas.width / canvasTarjetas.height;
                        const imgHeight = usableWidth / ratio;

                        pdf.addImage(imgTarjetas, 'JPEG', margin, cursorY, usableWidth, imgHeight);
                        cursorY += imgHeight + 15;
                    }

                    // 6. Procesar Graficas Individualmente
                    for (let i = 0; i < canvases.length; i++) {
                        const chartCanvas = canvases[i];
                        const chartInstance = Chart.getChart(chartCanvas.id);

                        if (chartInstance) {
                            const imgData = chartInstance.toBase64Image('image/jpeg', 1.0);
                            const ratio = chartCanvas.width / chartCanvas.height;

                            let cWidth = usableWidth;
                            let cHeight = usableWidth / ratio;

                            // Limitador de altura para mantener legibilidad
                            if (cHeight > 95) {
                                cHeight = 95;
                                cWidth = cHeight * ratio;
                            }

                            // Control de saltos de pagina
                            if (cursorY + cHeight + 20 > pdf.internal.pageSize.getHeight() - margin) {
                                pdf.addPage();
                                cursorY = margin;
                            }

                            // Extraer y colocar el titulo de la grafica
                            const contenedor = chartCanvas.closest('.bg-white');
                            const etiquetaH3 = contenedor ? contenedor.querySelector('h3') : null;
                            const tituloGrafica = etiquetaH3 ? etiquetaH3.innerText : "Grafica de Datos";

                            pdf.setFont("helvetica", "bold");
                            pdf.setFontSize(12);
                            pdf.setTextColor(15, 23, 42);
                            pdf.text(tituloGrafica, margin, cursorY + 5);
                            cursorY += 12;

                            // Imprimir grafica centrada
                            const xPos = margin + ((usableWidth - cWidth) / 2);
                            pdf.addImage(imgData, 'JPEG', xPos, cursorY, cWidth, cHeight, undefined, 'FAST');
                            cursorY += cHeight + 15;
                        }
                    }

                    pdf.save("Reporte_Estadistico_" + nombreModulo.replace(/ /g, "_") + ".pdf");

                } catch (error) {
                    console.error("Error procesando PDF:", error);
                    alert("Ocurrio un error al generar el archivo. Verifica la consola del navegador.");
                } finally {
                    if(btn && btn.innerText) {
                        btn.innerText = textoOriginal;
                        btn.disabled = false;
                    }
                }
            }

            // Puente de compatibilidad
            window.generarReporteProfesional = function(titulo, ids) {
                generarPDFReporteCompleto(titulo);
            };
        </script>
    </body>
</html>