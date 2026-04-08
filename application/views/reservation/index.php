<div class="app-content content ">
    <div class="content-overlay"></div>
    <div class="header-navbar-shadow"></div>
    <div class="content-wrapper container-xxl p-0">
        <div class="content-header row">
        </div>
        <div class="content-body">
            <section id="reservations">

                <div class="content-header row">
                    <div class="content-header-left col-md-8 col-12 mb-2">
                        <div class="row breadcrumbs-top">
                            <div class="col-12">
                                <h2 class="content-header-title float-start mb-0">Lista de <?php echo strtolower($selected_sub_menu); ?></h2>
                                <div class="breadcrumb-wrapper">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="#"><?php echo $selected_menu; ?></a>
                                        </li>
                                        <li class="breadcrumb-item active"><span><?php echo $selected_sub_menu; ?></span>
                                        </li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div id="container_calendar" class="card p-2">
                            <div class="col-12 mb-2">
                                <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 gap-md-3">
                                    <div class="d-flex align-items-center gap-1"><p class="mb-0">Finalizado</p><div id="guiaColorF" class="rounded" style="width: 20px; height: 20px;"></div></div>
                                    <div class="d-flex align-items-center gap-1"><p class="mb-0">Reservado</p><div id="guiaColorR" class="rounded" style="width: 20px; height: 20px;"></div></div>
                                    <div class="d-flex align-items-center gap-1"><p class="mb-0">Ocupado</p><div id="guiaColorO" class="rounded" style="width: 20px; height: 20px;"></div></div>
                                    <div class="d-flex align-items-center gap-1"><p class="mb-0">Libre</p><div id="guiaColorL" class="rounded" style="width: 20px; height: 20px;"></div></div>
                                    <div class="d-flex align-items-center gap-1"><p class="mb-0">Pendiente</p><div id="guiaColorP" class="rounded" style="width: 20px; height: 20px; background:#FF7AD9;"></div></div>
                                </div>
                            </div>
                            
                            <div id="filter" class="row align-items-center mb-2">
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start flex-wrap gap-1">
                                    <h4 class="mb-0">Mostrar</h4>
                                    <div class="form-inline d-flex align-items-center flex-wrap gap-1 mx-md-2">
                                        <h6 class="mb-0">Finalizados</h6>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckChecked">
                                        </div>
                                        <h6 class="mb-0">con</h6>
                                        <select class="form-select" id="viewMode" style="min-width: 130px;">
                                            <option value="0" selected>Todos</option>
                                            <option value="Ocupado">Ocupados</option>
                                            <option value="Reservado">Reservados</option>
                                            <option value="Libre">Libre</option>
                                            <option value="Pendiente">Pendientes</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="table-responsive">
                                <div id="calendar" style="min-width: 800px;"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="update_reservation_modal" data-bs-backdrop="static" data-bs-target="#" data-bs-keyboard="false" tabindex="-1">
                    <div class="modal-dialog modal-fullscreen-lg-down modal-xl modal-dialog-centered">
                        <div class="modal-content mx-auto">
                            <div class="modal-header bg-transparent">
                                <div aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item">Reserva</li>
                                        <li class="breadcrumb-item active idReservation" aria-current="page"></li>
                                    </ol>
                                </div>
                                <button type="reset" class="btn-close reset cancel_update" style="margin-bottom: 2px;" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body px-sm-5 pb-5">

                                <ul class="nav nav-tabs flex-wrap" id="tabContenido">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#modal-detalles">Detalles</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#modal-modificacon">Modificación</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#modal-salida">Salida y pago</a>
                                    </li>
                                </ul>

                                <div class="tab-content">

                                    <div class="tab-pane fade show active col-12" id="modal-detalles">
                                        <div class="row">
                                            <div class="col-12 col-md-6 mb-2">
                                                <div class="card h-100 border">
                                                    <div class="card-header border-bottom">Datos hospedaje</div>
                                                    <div class="card-body pt-2">
                                                        <p class="lead fw-bold mb-0">Entrada:</p>
                                                        <p class="card-text mb-1 detalle-entrada"></p>
                                                        <p class="lead fw-bold mb-0">Salida:</p>
                                                        <p class="card-text mb-1 detalle-salida"></p>
                                                        <p class="lead fw-bold mb-0">Tiempo estimado:</p>
                                                        <p class="card-text mb-0 detalle-tiempo"></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 mb-2">
                                                <div class="card h-100 border">
                                                    <div class="card-header border-bottom">Información de la habitación</div>
                                                    <div class="card-body pt-2">
                                                        <p class="lead fw-bold mb-0">Número de habitación:</p>
                                                        <p class="card-text mb-1 detalle-numH"></p>
                                                        <p class="lead fw-bold mb-0">Tipo de habitación:</p>
                                                        <p class="card-text mb-1 detalle-tipoH"></p>
                                                        <p class="lead fw-bold mb-0">Tipo cama:</p>
                                                        <p class="card-text mb-0 detalle-tipoC"></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="card border">
                                                    <div class="card-header border-bottom">Información del huésped</div>
                                                    <div class="card-body pt-2 d-flex flex-wrap">
                                                        <div class="col-12 col-md-6 mb-1" id="salida-huesped">
                                                            <p class="lead fw-bold mb-0 huesped-dni">Nombres:</p>
                                                            <p class="card-text mb-1 detalle-nombres huesped-dni"></p>
                                                            <p class="lead fw-bold mb-0 huesped-dni">Apellidos:</p>
                                                            <p class="card-text mb-1 detalle-apellidos huesped-dni"></p>
                                                            <p class="lead fw-bold mb-0 huesped-ruc">Razón social:</p>
                                                            <p class="card-text mb-1 detalle-razonSc huesped-ruc"></p>
                                                            <p class="lead fw-bold mb-0">Dirección:</p>
                                                            <p class="card-text mb-0 detalle-direccion"></p>
                                                        </div>
                                                        <div class="col-12 col-md-6">
                                                            <p class="lead fw-bold mb-0">Tipo documento:</p>
                                                            <p class="card-text mb-1 detalle-tipoDoc"></p>
                                                            <p class="lead fw-bold mb-0">Número de documento:</p>
                                                            <p class="card-text mb-0 detalle-numDoc"></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="modal-modificacon">
                                        <div class="col-12 mb-2 text-center">
                                            <h1 class="mb-1">Habitación <span class="fs-4" id="numRoom"></span></h1>
                                        </div>
                                        <form method="POST" enctype="multipart/form-data" id="update_reservation_form" class="row gy-1" onsubmit="return false">
                                            <div class="col-12 col-md-6 col-lg-4">
                                                <label class="form-label">Tipo de Habitación</label>
                                                <input type="text" name="type_room" class="form-control" placeholder="Tipo de Habitación" disabled />
                                            </div>
                                            <div class="col-12 col-md-6 col-lg-4">
                                                <label class="form-label">Tipo de Cama</label>
                                                <input type="text" name="bed_name" class="form-control" placeholder="Tipo de Cama" disabled />
                                            </div>
                                            <div class="col-12 col-md-6 col-lg-4">
                                                <label class="form-label">Límite de Personas</label>
                                                <input type="text" name="person_limit" class="form-control" placeholder="Límite de Personas" disabled />
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <label class="form-label">Fecha de Inicio</label>
                                                <input type="date" name="checkin_date" class="form-control" required />
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <label class="form-label">Fecha de Termino</label>
                                                <input type="date" name="checkout_date" class="form-control" required />
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <label class="form-label">Hora de Inicio</label>
                                                <input type="time" name="checkin_time" class="form-control" required />
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <label class="form-label">Hora de Termino</label>
                                                <input type="time" name="checkout_time" class="form-control" required />
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <label class="form-label">Estado de Habitación</label>
                                                <select name="room_status" id="mySelect" class="form-select">
                                                    <option value="Ocupado">Ocupado</option>
                                                    <option value="Reservado">Reservado</option>
                                                    <option value="Libre">Libre</option>
                                                </select>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <label class="form-label">Precio Habitación</label>
                                                <input type="number" name="payment_room" class="form-control" placeholder="Precio" required />
                                            </div>

                                            <input type="hidden" name="id_payment">
                                            <input type="hidden" name="id_reservation">
                                            <input type="hidden" name="id_room">
                                            
                                            <div class="col-12 text-center mt-3 d-flex flex-wrap justify-content-center gap-2">
                                                <button id="btn_update_reservation" type="submit" class="btn btn-primary">Guardar Reserva</button>
                                                <button type="reset" class="btn btn-outline-secondary reset cancel_update" data-bs-dismiss="modal">Cancelar</button>
                                            </div>
                                        </form>
                                    </div>

                                    <div class="tab-pane fade" id="modal-salida">
                                        <form method="POST" enctype="multipart/form-data" id="departure_reservation_form" onsubmit="return false">
                                            <div class="card border mb-2">
                                                <div class="card-header border-bottom py-1">
                                                    <h5 class="mb-0 text-muted">Información General</h5>
                                                </div>
                                                <div class="card-body pt-2 pb-0">
                                                    <div class="row">
                                                        <div class="col-12 col-sm-6 col-md-4 mb-2">
                                                            <p class="card-subtitle fw-bold mb-50">Entrada:</p>
                                                            <span class="card-text detalle-entrada"></span>
                                                        </div>
                                                        <div class="col-12 col-sm-6 col-md-4 mb-2">
                                                            <p class="card-subtitle fw-bold mb-50">Salida:</p>
                                                            <span class="card-text detalle-salida"></span>
                                                        </div>
                                                        <div class="col-12 col-md-4 mb-2">
                                                            <p class="card-subtitle fw-bold mb-50">Habitación:</p>
                                                            <span class="card-text detalle-numH"></span> - <span class="card-text detalle-tipoH"></span>
                                                        </div>
                                                        <div class="col-12 col-sm-6 col-md-4 mb-2 huesped-dni">
                                                            <p class="card-subtitle fw-bold mb-50">Apellidos:</p>
                                                            <span class="card-text detalle-apellidos"></span>
                                                        </div>
                                                        <div class="col-12 col-sm-6 col-md-4 mb-2 huesped-dni">
                                                            <p class="card-subtitle fw-bold mb-50">Nombres:</p>
                                                            <span class="card-text detalle-nombres"></span>
                                                        </div>
                                                        <div class="col-12 col-md-8 mb-2 huesped-ruc">
                                                            <p class="card-subtitle fw-bold mb-50">Razón social:</p>
                                                            <span class="card-text detalle-razonSc"></span>
                                                        </div>
                                                        <div class="col-12 col-md-4 mb-2">
                                                            <p class="card-subtitle fw-bold mb-50">Documento:</p>
                                                            <span class="card-text detalle-numDoc"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <h5 class="text-muted mt-3 mb-1">Costo de alojamiento</h5>
                                            <div class="row gy-1 mb-2">
                                                <div class="col-12 col-md-4">
                                                    <label class="form-label">Monto habitación</label>
                                                    <input type="number" name="payment_room" class="form-control" placeholder="0.00" disabled required />
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <label class="form-label">Monto extra</label>
                                                    <input type="number" name="payment_extra" class="form-control" placeholder="0.00" required />
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <label class="form-label">Sub total</label>
                                                    <input type="number" name="payment_subTotal" class="form-control text-end fw-bold" placeholder="0.00" disabled required />
                                                </div>
                                                <div class="col-12 col-md-4 offset-md-8 mt-1">
                                                    <label class="form-label text-danger">Descuento</label>
                                                    <input type="number" name="payment_discount" class="form-control text-end border-danger" placeholder="0.00" />
                                                </div>
                                            </div>
                                            
                                            <hr>

                                            <div class="row gy-1 align-items-end mb-2">
                                                <div class="col-12 col-sm-6 col-md-4">
                                                    <label class="form-label">Adelanto (S/)</label>
                                                    <input type="number" name="payment_cancelled" class="form-control" placeholder="0.00" required />
                                                </div>
                                                <div class="col-12 col-sm-6 col-md-4">
                                                    <label class="form-label">Falta Pagar (S/)</label>
                                                    <input type="number" name="payment_lack" class="form-control text-warning fw-bold" placeholder="0.00" disabled />
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <label class="form-label">Total a pagar (S/)</label>
                                                    <input type="number" name="payment_total" class="form-control text-end bg-primary text-white fw-bold" placeholder="0.00" />
                                                </div>
                                                
                                                <div class="col-12 col-sm-6 col-md-4 mt-2">
                                                    <label class="form-label">Fecha Salida</label>
                                                    <input type="date" name="departure_date" class="form-control" />
                                                </div>
                                                <div class="col-12 col-sm-6 col-md-4 mt-2">
                                                    <label class="form-label">Hora Salida</label>
                                                    <input type="time" name="departure_time" class="form-control" />
                                                </div>
                                                <div class="col-12 col-md-4 mt-2">
                                                    <button id="departure_btn" type="button" class="btn btn-secondary w-100"><i data-feather="check-square" class="me-50"></i>Marcar salida</button>
                                                </div>
                                            </div>

                                            <h5 class="text-muted mt-3 mb-1">Resumen de Pagos</h5>
                                            <p class="mb-1"><span class="fw-bold">Salida del huésped: </span><span class="detalle-salidaF text-primary"></span> <span class="detalle-salidaH text-primary"></span></p>
                                            
                                            <div class="table-responsive rounded border">
                                                <table class="table table-striped mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <th style="width: 60%;">Pago Habitación</th>
                                                            <td class="text-end detalle-pagoHab"></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Pago Extra</th>
                                                            <td class="text-end detalle-pagoExtra"></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Sub Total</th>
                                                            <td class="text-end detalle-subTotal"></td>
                                                        </tr>
                                                        <tr>
                                                            <th class="text-danger">Descuento</th>
                                                            <td class="text-end text-danger detalle-descuento"></td>
                                                        </tr>
                                                        <tr class="table-active">
                                                            <th class="fs-5">TOTAL</th>
                                                            <td class="text-end fw-bolder fs-5 detalle-totalPagar"></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <input type="hidden" name="id_reservation">
                                            <input type="hidden" name="id_payment">
                                            <input type="hidden" name="id_room">
                                            
                                            <div class="col-12 text-center mt-3 d-flex flex-wrap justify-content-center gap-2">
                                                <button id="btn_update_payment" type="submit" class="btn btn-primary">Guardar cambios</button>
                                                <button id="btn_finish_reservation" type="button" class="btn btn-danger">Finalizar Reserva</button>
                                                <button type="reset" class="btn btn-outline-secondary reset cancel_update" data-bs-dismiss="modal">Cancelar</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="completed_modal" data-bs-backdrop="static" tabindex="-1">
                    <div class="modal-dialog modal-fullscreen-lg-down modal-xl modal-dialog-centered">
                        <div class="modal-content mx-auto">
                            <div class="modal-header bg-transparent">
                                <div aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item">Reserva</li>
                                        <li class="breadcrumb-item active idReservation" aria-current="page"></li>
                                    </ol>
                                </div>
                                <button type="reset" class="btn-close reset cancel_update" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body px-sm-5 pb-5">
                                <ul class="nav nav-tabs" id="tabContenidoCompleted">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#modal-detalles-completed">Detalles</a>
                                    </li>
                                </ul>

                                <div class="tab-content">
                                    <div class="tab-pane fade show active col-12" id="modal-detalles-completed">
                                        <div class="row">
                                            <div class="col-12 mt-2">
                                                <div class="card border">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-12 col-md-6 mb-2">
                                                                <h5 class="text-primary mb-1">Hospedaje</h5>
                                                                <p class="mb-50"><span class="fw-bolder me-1">Entrada: </span><span class="detalle-entrada"></span></p>
                                                                <p class="mb-50"><span class="fw-bolder me-1">Salida: </span><span class="detalle-salida"></span></p>
                                                                <p class="mb-0"><span class="fw-bolder me-1">Tiempo estimado:</span><span class="detalle-tiempo"></span></p>
                                                            </div>
                                                            <div class="col-12 col-md-6 mb-2">
                                                                <h5 class="text-primary mb-1">Habitación</h5>
                                                                <p class="mb-50"><span class="fw-bolder me-1">Número: </span><span class="detalle-numH"></span></p>
                                                                <p class="mb-50"><span class="fw-bolder me-1">Tipo: </span><span class="detalle-tipoH"></span></p>
                                                                <p class="mb-0"><span class="fw-bolder me-1">Cama: </span><span class="detalle-tipoC"></span></p>
                                                            </div>
                                                            <div class="col-12">
                                                                <hr>
                                                            </div>
                                                            <div class="col-12 col-md-6 mb-2">
                                                                <h5 class="text-primary mb-1">Huésped</h5>
                                                                <p class="mb-50 huesped-dni"><span class="fw-bolder me-1">Nombres: </span><span class="detalle-nombres"></span></p>
                                                                <p class="mb-50 huesped-dni"><span class="fw-bolder me-1">Apellidos: </span><span class="detalle-apellidos"></span></p>
                                                                <p class="mb-50 huesped-ruc"><span class="fw-bolder me-1">Razon social: </span><span class="detalle-razonSc"></span></p>
                                                                <p class="mb-0"><span class="fw-bolder me-1">Dirección: </span><span class="detalle-direccion"></span></p>
                                                            </div>
                                                            <div class="col-12 col-md-6 mb-2">
                                                                <h5 class="text-white mb-1 d-none d-md-block">.</h5>
                                                                <p class="mb-50"><span class="fw-bolder me-1">Tipo documento: </span><span class="detalle-tipoDoc"></span></p>
                                                                <p class="mb-0"><span class="fw-bolder me-1">N° de documento: </span><span class="detalle-numDoc"></span></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </section>
            </div>
    </div>
</div>