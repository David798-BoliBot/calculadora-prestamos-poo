# calculadora-prestamos-poo

Calculadora de prestamos desarrollado en PHP mediante Programación Orientada a Objetos

Aplicación web desarrollada en PHP que permite calcular
el valor aproximado de un préstamo mediante interés simple,
aplicando los principios de la Programación Orientada
a Objetos (POO).

El usuario puede ingresar el monto del préstamo, la tasa
de interés anual y el plazo en meses para obtener una
estimación del interés generado, el total a pagar y la
cuota mensual.

## Tecnologías utilizadas

- PHP 8.
- HTML5.
- CSS3.
- Programación Orientada a Objetos.
- XAMPP.
- Visual Studio Code.
- InfinityFree.
- Git y GitHub.

## Funcionalidades

- Ingreso de los datos del préstamo.
- Cálculo del interés simple.
- Cálculo del valor total a pagar.
- Cálculo de la cuota mensual aproximada.
- Validación de campos obligatorios y valores numéricos.
- Presentación clara de los resultados.
- Interfaz adaptable a dispositivos móviles.
- Actualización de página sin reenviar el formulario.

## Estructura del proyecto

```text
calculadora-prestamos-poo/
├── diseño/
│   └── estilos.css
├── src/
│   └── Prestamo.php
├── index.php
└── README.md
```

- `index.php`: contiene el formulario, las validaciones
  y la presentación de los resultados.
- `src/Prestamo.php`: contiene la clase Prestamo y
  la lógica de los cálculos financieros.
- `diseño/estilos.css`: contiene los estilos visuales.
- `README.md`: documentación del proyecto.

## Programación Orientada a Objetos

La clase `Prestamo` contiene los siguientes atributos
privados:

- monto
- tasaInteres
- plazo

También implementa un constructor y los siguientes
métodos públicos:

| Método | Descripción |
|---|---|
| calcularInteres() | Calcula el interés generado. |
| calcularTotalPagar() | Calcula el total a pagar. |
| calcularCuotaMensual() | Calcula la cuota mensual. |
| obtenerResumen() | Retorna los resultados del préstamo. |

El uso de atributos privados permite aplicar el
encapsulamiento y separar la lógica de negocio
de la interfaz de usuario.

## Fórmulas utilizadas

- Interés = Monto × (Tasa anual / 100) × (Meses / 12)
- Total a pagar = Monto + Interés
- Cuota mensual = Total a pagar / Meses

## Ejemplo de funcionamiento

Datos ingresados:

- Monto: $1.000,00
- Tasa de interés anual: 16 %
- Plazo: 12 meses

Resultados:

| Concepto | Valor |
|---|---:|
| Monto solicitado | $1.000,00 |
| Interés generado | $160,00 |
| Total a pagar | $1.160,00 |
| Cuota mensual aproximada | $96,67 |

Los resultados son estimaciones mediante interés simple
y no incluyen comisiones, seguros u otros cargos.

## Instrucciones de ejecución local

1. Descargar o clonar el repositorio.
2. Instalar XAMPP.
3. Colocar los archivos del proyecto dentro de la carpeta
   `C:\xampp\htdocs\calculadora-prestamos`.
4. Iniciar Apache desde el panel de control de XAMPP.
5. Abrir la siguiente dirección en el navegador:

   http://localhost/calculadora-prestamos/

No es necesario iniciar MySQL, debido a que el proyecto
no utiliza una base de datos.

## Publicación de la aplicación

La aplicación se encuentra publicada en el servicio
de alojamiento gratuito InfinityFree.

[Acceder a la calculadora de préstamos](https://calculadora-prestamo-poo.infinityfreeapp.com/)

## Información académica

- Autor: David Guevara.
- Asignatura: Desarrollo Web.
- Proyecto: Calculadora de préstamos con PHP y POO.

Proyecto académico desarrollado para aplicar los
principios de la Programación Orientada a Objetos
en el desarrollo de aplicaciones web con PHP.
