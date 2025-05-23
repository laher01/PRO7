@php
    $establishment = $document->establishment;
    $document_number = $document->series.'-'.str_pad($document->number, 8, '0', STR_PAD_LEFT);
@endphp
<html>
<head>
</head>
<body>
<table class="full-width">
    <tr>
        @if($company->logo)
            <td width="10%">
                <img src="data:{{mime_content_type(public_path("storage/uploads/logos/{$company->logo}"))}};base64, {{base64_encode(file_get_contents(public_path("storage/uploads/logos/{$company->logo}")))}}" alt="{{ $company->name }}" class="company_logo" style="max-width: 300px">
            </td>
        @else
            <td width="10%">
                {{--<img src="{{ asset('logo/logo.jpg') }}" class="company_logo" style="max-width: 150px">--}}
            </td>
        @endif
        <td width="50%" class="pl-3">
            <div class="text-left">
                <h3 class="">{{ $company->name }}</h3>
                <h4>{{ 'RUC '.$company->number }}</h4>
                <h5 style="text-transform: uppercase;">
                    {{ ($establishment->address !== '-')? $establishment->address : '' }}
                    {{ ($establishment->district_id !== '-')? ', '.$establishment->district->description : '' }}
                    {{ ($establishment->province_id !== '-')? ', '.$establishment->province->description : '' }}
                    {{ ($establishment->department_id !== '-')? '- '.$establishment->department->description : '' }}
                </h5>
                <h5>{{ ($establishment->email !== '-')? $establishment->email : '' }}</h5>
                <h5>{{ ($establishment->telephone !== '-')? $establishment->telephone : '' }}</h5>
            </div>
        </td>
        <td width="40%" class="border-box p-4 text-center">
            <h4 class="text-center">{{ $document->document_type->description }}</h4>
            <h3 class="text-center">{{ $document_number }}</h3>
        </td>
    </tr>
</table>
<table class="full-width border-box mt-10 mb-10">
    <tbody>
    <tr>
        <td>Fecha Emisión: {{ $document->date_of_issue->format('Y-m-d') }}</td>
    </tr>
    <tr>
        <td>Fecha Inicio de Traslado: {{ $document->date_of_shipping->format('Y-m-d') }}</td>
    </tr>
    <tr>
        <td>Peso Bruto Total({{ $document->unit_type_id }}): {{ $document->total_weight }}</td>
    </tr>
    <tr>
        <td>
            Punto de Partida: {{ $document->sender_address_data['location_id'] }}
            - {{ $document->sender_address_data['address'] }},
            @php
                $district = App\Models\Tenant\Catalogs\District::find($document->sender_address_data['location_id']);
            @endphp
            {{ $district->description }}, {{ $district->province->description }}, {{ $district->province->department->description }}
        </td>
    </tr>
    <tr>
        <td>
            Punto de Llegada: {{ $document->receiver_address_data['location_id'] }}
            - {{ $document->receiver_address_data['address'] }},
            @php
                $district = App\Models\Tenant\Catalogs\District::find($document->receiver_address_data['location_id']);
            @endphp
            {{ $district->description }}, {{ $district->province->description }}, {{ $district->province->department->description }}
        </td>
    </tr>
    <tr>
        <td>Datos del Remitente: {{ $document->sender_data['name'] }}
            - {{ $document->sender_data['identity_document_type_description'] }} {{ $document->sender_data['number'] }}</td>
    </tr>
    <tr>
        <td>Datos del Destinatario: {{ $document->receiver_data['name'] }}
            - {{ $document->receiver_data['identity_document_type_description'] }} {{ $document->receiver_data['number'] }}</td>
    </tr>
    @if($document->payer)
    <tr>
        <td>Datos del Pagador de Flete: {{ $document->payer['description'] }}
            - {{ $document->payer['name'] }} - {{ $document->payer['identity_document_type_description'] }} {{ $document->payer['number'] }}</td>
    </tr>
    @endif
    </tbody>
</table>

@if($document['reference_documents'])
    <table class="full-width border-box mt-10 mb-10">
        <thead>
        <tr>
            <th class="border-bottom text-left" colspan="2">DOCUMENTOS RELACIONADOS</th>
        </tr>
        </thead>
        <tbody>
        @foreach($document['reference_documents'] as $row)
            <tr>
                <td>{{ $row['document_type']['description'] }}: {{ $row['number'] }}</td>
                <td>RUC: {{ $row['customer'] }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif

<table class="full-width border-box mt-10 mb-10">
    <thead>
    <tr>
        <th class="border-bottom text-left text-white" colspan="2">TRANSPORTE</th>
    </tr>
    </thead>
    <tbody>
    @if($document->is_transport_m1l)
    <tr>
        <td colspan="2">Indicador de traslado en vehículos de categoría M1 o L: SI</td>
    </tr>
    <tr>
        @if($document->license_plate_m1l)
            <td colspan="2">Placa de vehículo: {{ $document->license_plate_m1l}}</td>
        @endif
    </tr>
    @elseif($document->transport_mode_type_id === '01')
        @php
            $document_type_dispatcher = App\Models\Tenant\Catalogs\IdentityDocumentType::findOrFail($document->dispatcher->identity_document_type_id);
        @endphp
        <tr>
            <td>Nombre y/o razón social: {{ $document->dispatcher->name }}</td>
            <td>{{ $document_type_dispatcher->description }}: {{ $document->dispatcher->number }}</td>
        </tr>
    @else
        <!-- Vehículo Principal -->
        <tr>
            <td colspan="2">Vehículo Principal:</td>
        </tr>
        @if($document->transport_data)
        <tr>
            <td>Número de placa del vehículo Principal: {{ $document->transport_data['plate_number'] ?? '' }}</td>
            <td>Modelo: {{ $document->transport_data['model'] ?? '' }}</td>
        </tr>
        <tr>
            <td>Marca: {{ $document->transport_data['brand'] ?? '' }}</td>
            <td>Certificado de Habilitación Vehicular: {{ $document->transport_data['tuc'] ?? '' }}</td>
        </tr>
        @endif

        <!-- Vehículos Secundarios -->
        @if($document->secondary_transports && count($document->secondary_transports) > 0)
        @foreach($document->secondary_transports as $index => $row)
        <tr>
            <td colspan="2">Vehículo Secundario {{ $index + 1 }}:</td>
        </tr>
        <tr>
            <td>Nº de placa: {{ $row["plate_number"] ?? '' }}</td>
            <td>Modelo: {{ $row["model"] ?? '' }}</td>
        </tr>
        <tr>
            <td>Marca: {{ $row["brand"] ?? '' }}</td>
            <td>Certificado de Habilitación Vehicular: {{ $row['tuc'] ?? '' }}</td>
        </tr>
        @endforeach
        @endif
        <tr>
            <td colspan="2" style="padding-top: 10px; padding-bottom: 10px;"></td>
        </tr>
        <!-- Conductor Principal -->
        @if($document->driver)
        <tr>
            <td colspan="2">Conductor Principal:</td>
        </tr>
        <tr>
            <td>DNI {{ $document->driver->number ?? '' }} - {{ $document->driver->name ?? '' }}</td>
            <td>Nº de licencia de conducir: {{ $document->driver->license ?? '' }}</td>
        </tr>
        @endif
        
        <!-- Conductores Secundarios -->
        @if($document->secondary_drivers && count($document->secondary_drivers) > 0)
        @foreach($document->secondary_drivers as $index => $row)
        <tr>
            <td colspan="2">Conductor Secundario {{ $index + 1 }}:</td>
        </tr>
        <tr>
            <td>DNI {{ $row['number'] ?? '' }} - {{ $row['name'] ?? '' }}</td>
            <td>Nº de licencia de conducir: {{ $row['license'] ?? '' }}</td>
        </tr>
        @endforeach
        @endif
    @endif
    </tbody>
</table>
<!--
@if($document->secondary_transports)
    <table class="full-width border-box mt-10 mb-10"> 
        <thead>
        <tr>
            <th class="border-bottom text-left" colspan="2">Vehículos Secundarios</th>
        </tr>
        </thead>
        <tbody>
        @foreach($document->secondary_transports as $row)
        <tr>
            @if($row["plate_number"])
                <td>Número de placa del vehículo: {{ $row["plate_number"] }}</td>
            @endif
            @if($row['tuc'])
                <td>Certificado de habilitación vehicular: {{ $row['tuc'] }}</td>
            @endif
        </tr>
        @endforeach
        </tbody>
    </table>
@endif
@if($document->secondary_drivers)
    <table class="full-width border-box mt-10 mb-10">
        <thead>
        <tr>
            <th class="border-bottom text-left" colspan="3">Conductores Secundarios</th>
        </tr>
        </thead>
        <tbody>
        @foreach($document->secondary_drivers as $row)
        <tr>
            @if($row['name'])
                <td>Conductor: {{$row['name']}}</td>
            @endif
            @if($row['number'])
                <td>Documento: {{ $row['number'] }}</td>
            @endif
            @if($row['license'])
                <td>Licencia: {{ $row['license'] }}</td>
            @endif
        </tr>
        @endforeach
        </tbody>
    </table>
@endif -->

<table class="full-width border-box mt-10 mb-10">
    <thead class="">
    <tr>
        <th class="border-top-bottom text-center">Item</th>
        <th class="border-top-bottom text-center">Código</th>
        <th class="border-top-bottom text-left">Descripción</th>
        <th class="border-top-bottom text-left">Modelo</th>
        <th class="border-top-bottom text-center">Unidad</th>
        <th class="border-top-bottom text-right">Cantidad</th>
    </tr>
    </thead>
    <tbody>
    @foreach($document->items as $row)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td class="text-center">{{ $row->item->internal_id }}</td>
            <td class="text-left">
                @if($row->name_product_pdf)
                    {!!$row->name_product_pdf!!}
                @else
                    {!!$row->item->description!!}
                @endif

                @if (!empty($row->item->presentation)) {!!$row->item->presentation->description!!} @endif

                @if($row->attributes)
                    @foreach($row->attributes as $attr)
                        <br/><span style="font-size: 9px">{!! $attr->description !!} : {{ $attr->value }}</span>
                    @endforeach
                @endif
                @if($row->discounts)
                    @foreach($row->discounts as $dtos)
                        <br/><span style="font-size: 9px">{{ $dtos->factor * 100 }}% {{$dtos->description }}</span>
                    @endforeach
                @endif
                @if($row->relation_item->is_set == 1)
                    <br>
                    @inject('itemSet', 'App\Services\ItemSetService')
                    @foreach ($itemSet->getItemsSet($row->item_id) as $item)
                        {{$item}}<br>
                    @endforeach
                @endif

                @if($document->has_prepayment)
                    <br>
                    *** Pago Anticipado ***
                @endif
            </td>
            <td class="text-left">{{ $row->item->model ?? '' }}</td>
            <td class="text-center">{{ $row->item->unit_type_id }}</td>
            <td class="text-right">
                @if(((int)$row->quantity != $row->quantity))
                    {{ $row->quantity }}
                @else
                    {{ number_format($row->quantity, 0) }}
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@if($document->observations)
    <table class="full-width border-box mt-10 mb-10">
        <tr>
            <td class="text-bold border-bottom font-bold">OBSERVACIONES</td>
        </tr>
        <tr>
            <td>{{ $document->observations }}</td>
        </tr>
    </table>
@endif
@if($document->qr)
    <table class="full-width">
        <tr>
            <td class="text-left">
                <img src="data:image/png;base64, {{ $document->qr }}" style="margin-right: -10px;"/>
            </td>
        </tr>
    </table>
@endif
</body>
</html>
