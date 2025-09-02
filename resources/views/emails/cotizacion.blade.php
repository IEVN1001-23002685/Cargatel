<h2>Hola {{ $data['name'] }}</h2>

<p>Gracias por tu solicitud de cotización. Estos son los datos que recibimos:</p>

<ul>
    <li><strong>Nombre:</strong> {{ $data['name'] }}</li>
    <li><strong>Correo:</strong> {{ $data['email'] }}</li>
    <li><strong>Teléfono:</strong> {{ $data['phone'] }}</li>
    <li><strong>Fecha:</strong> {{ $data['fecha'] }}</li>
    <li><strong>Origen:</strong> {{ $data['origin'] }}</li>
    <li><strong>Destino:</strong> {{ $data['destination'] }}</li>
    <li><strong>Artículos:</strong> {{ $data['articulos'] }}</li>
</ul>

<p>Nos pondremos en contacto contigo lo antes posible.</p>

<p>Atentamente,<br>Cargatel</p>
