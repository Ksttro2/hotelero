<!-- jQuery 2.2.3 -->
<script src="js/jquery-2.2.3.min.js"></script>
<!-- jQuery UI 1.11.4 (no requerido para modal) -->
<script src="https://code.jquery.com/ui/1.11.4/jquery-ui.min.js"></script>




<link href='lib/fullcalendar.min.css' rel='stylesheet' />
<link href='lib/fullcalendar.print.min.css' rel='stylesheet' media='print' />
<link href='lib/scheduler.min.css' rel='stylesheet' />
<script src='lib/moment.min.js'></script>
<script src='lib/fullcalendar.min.js'></script>
<script src='lib/scheduler.min.js'></script>

<style>

  body {
    margin: 0;
    padding: 0;
    font-family: "Trebuchet MS",Helvetica,Arial,Verdana,sans-serif;
    font-size: 12px;
  }

  p {
    text-align: center;
  }

  #calendar {
  
    max-width: 2500px !important;
    margin: 0px auto;

  }

  .fc-resource-area td {
    cursor: pointer;
  }
  .close{
    float: right;
    font-size: 21px;
    font-weight: 700;
    line-height: 1;
    color: #F9E00A ;
    text-shadow: 0 1px 0 #FF5733 ;
    filter: alpha(opacity=20);
    opacity: 1;
  }
  .fc-timeline-event .fc-time {
    font-weight: 700;
    padding: 0 7px;
    display: none !important;
}
  

</style>


  <div id='calendar'></div>


  <!-- Modal add. update, delete-->
  <div class="modal fade" id="ModalEvent" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content modal-success">
        <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="titleEvent"> </h4>
              </div>
        <div class="modal-body" style="background-color: #D9F90A   !important;">
          <div class="row">
            <div class="col-md-offset-1 col-md-10">

              <div class="form-group"> 
                <div class="input-group">
                    <span class="input-group-addon"> Habitación &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
                     <select name="id_habitacion" id="id_habitacion" class="form-control">
                      <?php $rooms = HabitacionData::getAll();?>
                      <?php foreach($rooms as $room):?>
                      <option value="<?php echo $room->id;?>"><?php echo $room->nombre;?></option>
                      <?php endforeach;?>
                    </select> 
                </div>
              </div>

              <div class="form-group"> 
                <div class="input-group">
                    <span class="input-group-addon"> Check In  &nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;</span>
                    <input type="date" class="form-control" name="txtDate" id="txtDate" required >
                    <span class="input-group-addon"> Hora</span>
                    <input type="time" class="form-control" name="txtHour" id="txtHour"  required >
                </div>
              </div>

              <div class="form-group"> 
                <div class="input-group">
                    <span class="input-group-addon"> Check Out &nbsp;&nbsp; &nbsp;</span>
                    <input type="date" class="form-control" name="txtDateEnd" id="txtDateEnd"  required >
                    <span class="input-group-addon"> Hora &nbsp;&nbsp;</span>
                    <input type="time" class="form-control" name="txtHourEnd" id="txtHourEnd" required >

                </div>
              </div>

              <div class="form-group"> 
                <div class="input-group">
                  <span class="input-group-addon"> Documento &nbsp;&nbsp; </span>
                  <input type="text" class="form-control" name="documento" id="documento" required placeholder="Ingrese documento">
                </div>
              </div>

              <div class="form-group"> 
                <div class="input-group">
                  <span class="input-group-addon"> Nombres &nbsp;&nbsp; &nbsp;&nbsp;</span>
                  <input type="text" class="form-control" name="nombre" id="nombre" required placeholder="Nombres completos">
                </div>
              </div>

              <div class="form-group"> 
                <div class="input-group">
                  <span class="input-group-addon"> Dirección &nbsp;&nbsp; &nbsp;&nbsp;</span>
                  <input type="text" class="form-control" name="direccion" id="direccion" required placeholder="Dirección">
                </div>
              </div>

              <div class="form-group"> 
                <div class="input-group">
                  <span class="input-group-addon"> Observación </span>
                  <input type="text" class="form-control" name="observacion" id="observacion" required placeholder="Observación">
                </div>
              </div>

              <div class="form-group"> 
                <div class="input-group">
                  <span class="input-group-addon"> Pago </span>
                  <select class="form-control" id="estado_pago">
                    <option value="pendiente">Pendiente</option>
                    <option value="abonado">Abonado</option>
                    <option value="pagado">Pagado</option>
                  </select>
                  <span class="input-group-addon"> Monto </span>
                  <input type="number" step="0.01" min="0" class="form-control" id="monto_pago" placeholder="0.00" value="0">
                </div>
              </div>
 
              


            </div>
           </div>

          <input type="hidden" id="txtId" name="txtId"><br>
        
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-success"  id="btnAdd">Agregar</button>
          <button type="button" class="btn btn-secondary" id="btnUpdate">Actualizar</button>
          <button type="button" class="btn btn-danger" id="btnDel">Eliminar</button>
          <!-- Oculto por requerimiento: Tomar reserva (check-in directo) -->
          <!-- <button type="button" class="btn btn-primary" id="btnTomar">Tomar reserva</button> -->
          <button type="button" class="btn btn-default"  id="btnClose">Cancelar</button>
          
        </div>
      </div>
    </div>
  </div>




<script>

  $(function() { // document ready

    $('#calendar').fullCalendar({
      locale: 'es',
      now: new Date(),
      editable: true,
      selectable: true,
      aspectRatio: 1.7,
      scrollTime: '00:00',
      header: {
        left: 'promptResource today prev,next',
        center: 'title',
        right: 'timelineMonth,timelineDay,timelineThreeDays'
      },
      defaultView: 'timelineDay',
      views: {
        timelineThreeDays: {
          type: 'timeline',
          duration: { days: 5 } 
        }
      },
      resourceAreaWidth: '10%',   
      resourceColumns: [
        {
          labelText: 'Habitaciones', 
          field: 'title'
        }
      ],
      
            dayClick: function(date, jsEvent, view, resource) {
        var startDate = moment(date);
        var endDate = moment(date).add(1, 'hours');
        var fechaHora = startDate.format().split("T");
        var fechaHoraEnd = endDate.format().split("T");
        var check = moment(startDate).format('YYYY-MM-DD');
        var today = moment(new Date()).format('YYYY-MM-DD');
        var hIni = (fechaHora.length>1 && fechaHora[1]) ? fechaHora[1] : '00:00:00';
        var hFin = (fechaHoraEnd.length>1 && fechaHoraEnd[1]) ? fechaHoraEnd[1] : '00:00:00';
        $('#txtDate').val(fechaHora[0]);
        $('#txtHour').val(hIni);
        $('#txtDateEnd').val(fechaHoraEnd[0]);
        $('#txtHourEnd').val(hFin);
        if(resource && resource.id){
          $('#id_habitacion').val(resource.id);
          $('#titleEvent').html(resource.title);
        }else{
          var firstRoom = $('#id_habitacion option:first');
          $('#id_habitacion').val(firstRoom.val());
          $('#titleEvent').html(firstRoom.text());
        }
        if (check >= today) {
          $("#ModalEvent").modal('show');
        } else {
          alert('No se pueden crear reserva en el pasado!');
        }
      },
      select: function(startDate, endDate, mjsEvent, view, resource) {
        var fechaHora = startDate.format().split("T");
        var fechaHoraEnd = endDate.format().split("T");

        var check = moment(startDate).format('YYYY-MM-DD');
        var today = moment(new Date()).format('YYYY-MM-DD');

        var hIni = (fechaHora.length>1 && fechaHora[1]) ? fechaHora[1] : '00:00:00';
        var hFin = (fechaHoraEnd.length>1 && fechaHoraEnd[1]) ? fechaHoraEnd[1] : '00:00:00';

        $('#txtDate').val(fechaHora[0]);
        $('#txtHour').val(hIni);
        $('#txtDateEnd').val(fechaHoraEnd[0]);
        $('#txtHourEnd').val(hFin);

        if(resource && resource.id){
          $('#id_habitacion').val(resource.id);
          $('#titleEvent').html(resource.title);
        }else{
          // fallback: usar primer valor de la lista
          var firstRoom = $('#id_habitacion option:first');
          $('#id_habitacion').val(firstRoom.val());
          $('#titleEvent').html(firstRoom.text());
        }

        if (check >= today) {
          $("#ModalEvent").modal('show');
        } else {
          alert("No se pueden crear reserva en el pasado!");
        }
    },
      eventClick:function(calEvent){
            // H2
            if (calEvent.estado == "3") {
            $('#titleEvent').html(calEvent.title);
            // Information events
            $('#id_habitacion').val(calEvent.resourceId);
            $('#documento').val(calEvent.documento);
            $('#txtId').val(calEvent.id);
            $('#nombre').val(calEvent.title);
            $('#direccion').val(calEvent.direccion);
            $('#observacion').val(calEvent.observacion);
            

            datehhour= calEvent.start._i.split(" ");
            datehhourEnd= calEvent.end._i.split(" ");
            $('#txtDate').val(datehhour[0]);
            $('#txtHour').val(datehhour[1]);
            $('#txtDateEnd').val(datehhourEnd[0]);
            $('#txtHourEnd').val(datehhourEnd[1]);

            $("#ModalEvent").modal();
          }

            


      },
      eventResize:function(calEvent, delta, revertFunc){
        if (calEvent.estado == "3") {
        $('#txtId').val(calEvent.id);
          $('#nombre').val(calEvent.title);
          $('#documento').val(calEvent.documento);
          $('#direccion').val(calEvent.direccion);
          $('#id_habitacion').val(calEvent.resourceId);
          $('#observacion').val(calEvent.observacion);

          var fechaHora= calEvent.start.format().split("T");
          var fechaHoraEnd= calEvent.end.format().split("T");
          $('#txtDate').val(fechaHora[0]);
          $('#txtHour').val(fechaHora[1]);

          $('#txtDateEnd').val(fechaHoraEnd[0]);
          $('#txtHourEnd').val(fechaHoraEnd[1]);

          DataGUI();
          DataSendUI('actualizar',NewEvent,true);
        }



      }, 
      eventDrop:function(calEvent){
           if (calEvent.estado == "3") {
            
        
          $('#id_habitacion').val(calEvent.resourceId);
          $('#documento').val(calEvent.documento);
          $('#txtId').val(calEvent.id);
          $('#nombre').val(calEvent.title);
          $('#observacion').val(calEvent.observacion);

          var fechaHora= calEvent.start.format().split("T");
          var fechaHoraEnd= calEvent.end.format().split("T");
          $('#txtDate').val(fechaHora[0]);
          $('#txtHour').val(fechaHora[1]);

          $('#txtDateEnd').val(fechaHoraEnd[0]);
          $('#txtHourEnd').val(fechaHoraEnd[1]);

           DataGUI();
           DataSendUI('actualizar',NewEvent,true);
           }
 
      }, 
                          
      

      resources: "index.php?action=reserva",
      events: function(start, end, timezone, callback){
        var qs = { start: start && start.format ? start.format() : start, end: end && end.format ? end.format() : end };
        $.ajax({ url:'index.php?action=reservas', dataType:'json', data: qs })
         .done(function(data){
            if(window && window.console){ console.log('reservas/list resp:', data); }
            callback($.isArray(data)? data : []);
         })
         .fail(function(xhr){
            var t = (xhr && xhr.responseText) ? xhr.responseText : 'Error cargando reservas';
            if(window && window.console){ console.error('reservas/list error:', t); }
            callback([]);
         });
      },
      
 
 
     eventRender: function(calEvent, element) {

        
        var hoy = Date();
        
        if (calEvent.estado == '0' || calEvent.estado == 0) {
            element.css({
                'background-color': '#33ad85',
                'border-color': '#333333',
                'color': 'white'
            });
        }
        if (calEvent.estado == '3' || calEvent.estado == 3) {
            element.css({
                'background-color': '#f0ad4e',
                'border-color': '#333333',
                'color': 'white'
            });
        }
    }

    });
  
  });


   $('#bagregar').click(function(){
     
      DataGUI();
      DataSendUI('addroom',NewEvent);
      $('#ModalRoom').modal('toggle');
      limpiar();
      $('#calendar').fullCalendar('refetchResources');
    });

   $('#btnAdd').click(function(){
     
      DataGUI();
      DataSendUI('agregar',NewEvent);
      $('#ModalEvent').modal('toggle');
      limpiar();
    });

    $('#btnDel').click(function(){
      
      DataGUI();
      DataSendUI('eliminar',NewEvent);
      $('#ModalEvent').modal('toggle');
      limpiar();
    });

    $('#btnUpdate').click(function(){
      
      DataGUI();
      DataSendUI('actualizar',NewEvent);
      $('#ModalEvent').modal('toggle');
      limpiar();
    });

    $('#btnClose').click(function(){

      $('#ModalEvent').modal('toggle'),
      limpiar();
    });

    $('#btnClose1').click(function(){ 
      $('#ModalEvent').modal('toggle'),
      limpiar();
    });

  function limpiar() {
        document.getElementById("txtId").value = "";
        document.getElementById("id_habitacion").value = "";
        document.getElementById("documento").value = "";
        document.getElementById("nombre").value = "";
        document.getElementById("direccion").value = "";
        document.getElementById("txtDate").value = "";
        document.getElementById("txtDateEnd").value = "";
        document.getElementById("observacion").value = "";
        document.getElementById("estado_pago").value = "pendiente";
        document.getElementById("monto_pago").value = "0";
        $("#titleEvent").empty();

    }

    function DataGUI(){

         NewEvent={
        // TABLE EVENTO 
        id:$('#txtId').val(),
        id_habitacion:$('#id_habitacion').val(),
        documento:$('#documento').val(),
        nombre:$('#nombre').val(),
        direccion:$('#direccion').val(),
        observacion:$('#observacion').val(),
        start:(function(){ var d=$('#txtDate').val(); var h=$('#txtHour').val()||'12:00:00'; if(h.length===5) h+=':00'; return d+" "+h; })(),
        end:(function(){ var d=$('#txtDateEnd').val(); var h=$('#txtHourEnd').val()||'13:00:00'; if(h.length===5) h+=':00'; return d+" "+h; })()
      };
      // datos de pago
      NewEvent.estado_pago = $('#estado_pago').val();
      NewEvent.monto_pago = $('#monto_pago').val();

    }       

    function DataSendUI(accion,objEvento){ 
        if(accion === 'agregar'){
          if(!objEvento.id_habitacion){ alert('Seleccione una habitación.'); return; }
          if(!$.trim(objEvento.documento)){ alert('Ingrese documento del cliente.'); return; }
          if(!$.trim(objEvento.nombre)){ alert('Ingrese nombre del cliente.'); return; }
        }
        $.ajax({
          type:'POST',
          url:'index.php?action=reserva&accion='+accion,
          data:objEvento,
          success:function(msg){
            if(window && window.console){ console.log('reserva/agregar resp:', msg); }
            var ok = false, err = '';
            try {
              var r = (typeof msg === 'string') ? JSON.parse(msg) : msg;
              ok = (r === true) || (r && r.ok === true) || (r === 1) || (r === '1');
              if(!ok && r && r.error){ err = r.error; }
            } catch(e) {
              // si no es JSON, asumir truthy/falsy
              ok = !!msg;
            }
            if(ok){
              if(accion === 'agregar'){
                var d = $('#txtDate').val();
                if(d){ $('#calendar').fullCalendar('gotoDate', d); }
              }
              $('#calendar').fullCalendar('refetchEvents');
              try { if (document.activeElement) { $(document.activeElement).blur(); } } catch(e){}
              $('#ModalEvent').modal('hide');
            } else {
              alert(err || 'No se pudo guardar la reserva. Verifique los datos.');
            }
          },
          error:function(xhr){
            var t = (xhr && xhr.responseText) ? xhr.responseText : 'Hay un error';
            alert(t);
          }
        });

    }





</script>
<script src='lib/locale/es.js'></script>

<script>
// Autocompletar datos del cliente al ingresar documento en la reserva
$(document).on('blur', '#documento', function(){
  var doc = $.trim($(this).val());
  if(!doc) return;
  $.getJSON('index.php?action=buscar_persona', { term: doc })
   .done(function(list){
      if (list && list.length>0){
        var p = list[0];
        if(p && p.documento && p.documento.toString().indexOf(doc) !== -1){
          $('#nombre').val(p.nombre || '');
          $('#direccion').val(p.direccion || '');
          // ya existe, no se creará duplicado: reserva-action usa el existente
        }
      }
   });
});
</script>
  <!-- Oculto: script Tomar reserva por documento (check-in directo) -->
  <!--
  $(document).on('click','#btnTomar',function(){
    var documento = $('#documento').val();
    var id_habitacion = $('#id_habitacion').val();
    $.post('index.php?action=reserva&accion=tomar',{documento: documento, id_habitacion: id_habitacion}, function(resp){
      try{ var r = (typeof resp === 'string') ? JSON.parse(resp) : resp; }catch(e){ alert('Error al procesar'); return; }
      if(r && r.ok){
        alert('Reserva activada. Puede continuar con el proceso.');
        location.reload();
      }else{
        alert(r.error || 'No se pudo activar la reserva');
      }
    });
  });
  -->

