<div class="app-content content">
    <div class="content-overlay"></div>
    <div class="header-navbar-shadow"></div>
    <div class="content-wrapper container-xxl p-0">
        <div class="content-body">
            <section id="customer-report">
                <div class="content-header row">
                    <div class="content-header-left col-md-9 col-12 mb-2">
                        <div class="row breadcrumbs-top">
                            <div class="col-12">
                                <h2 class="content-header-title float-start mb-0">Reporte de Clientes</h2>
                                <div class="breadcrumb-wrapper">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="#">Reportes</a></li>
                                        <li class="breadcrumb-item active">Reporte de Clientes</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <form class="row gy-1 gx-2 align-items-end" onsubmit="return false;">
                                    <div class="col-12 col-md-3">
                                        <label class="form-label" for="document_number">Número Documento</label>
                                        <input type="text" class="form-control" id="document_number" name="document_number" placeholder="Ej. 70001234">
                                    </div>
                                    
                                    <div class="col-12 col-md-4">
                                        <label class="form-label" for="name">Nombre/Razón Social</label>
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Nombre del cliente">
                                    </div>
                                    
                                    <div class="col-12 col-md-2">
                                        <label class="form-label" for="status">Estado</label>
                                        <select class="form-select" id="status" name="status">
                                            <option value="">Todos</option>
                                            <option value="1">Activo</option>
                                            <option value="0">Inactivo</option>
                                        </select>
                                    </div>
                                    
                                    <div class="col-12 col-md-3 d-flex gap-1 mt-1 mt-md-0">
                                        <button type="button" class="btn btn-primary flex-grow-1" onclick="listar()">
                                            <i class="fas fa-search me-50"></i> Buscar
                                        </button>
                                        <button type="button" class="btn btn-danger flex-grow-1" onclick="resetear()">
                                            <i class="fas fa-times me-50"></i> Limpiar
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="tbllistado" class="table table-striped text-nowrap w-100">
                                        <thead>
                                            <tr>
                                                <th>Nombre/Razón Social</th>
                                                <th>Tipo Doc.</th>
                                                <th>Número Doc.</th>
                                                <th>Teléfono</th>
                                                <th>Email</th>
                                                <th>Dirección</th>
                                                <th>Estado</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>