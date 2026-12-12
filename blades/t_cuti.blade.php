@if(!$req->has('id'))
<div class="bg-white p-6 rounded-xl h-[570px]">
  <TableApi ref='apiTable' :api="landing.api" :columns="landing.columns" :actions="landing.actions">
    <template #header>
      <div class="flex gap-x-2">
        <RouterLink :to="$route.path + '/create?' + Date.parse(new Date())"
          class="bg-green-500 text-white hover:bg-green-600 font-semibold rounded-[4px] py-1 px-[10px] flex items-center gap-1">
          Tambah
          <icon fa="plus" />
        </RouterLink>

        <button
      @click="downloadExcel"
      class="bg-yellow-500 text-white hover:bg-yellow-600 font-semibold rounded-[4px] py-1 px-[10px] flex items-center gap-1"
    >
      <icon fa="download" />
      Download
    </button>
      </div>
    </template>

  </TableApi>
</div>
@else

@verbatim
<div class="flex flex-col gap-y-3">
  <div class="flex gap-x-4 px-2">
    <div class="flex flex-col border rounded shadow-sm px-6 py-6 <md:w-full w-full bg-white">

      <!-- HEADER START -->
      <div class="flex items-center mb-2 border-b pb-4">
        <button class="py-1 px-2 rounded transition-all text-blue-900 bg-white border border-blue-900 duration-300 hover:text-white hover:bg-blue-600" @click="onBack">
            <icon fa="arrow-left" size="sm"/>
            
          </button>
        <div v-show="is_to_upload">
          <h2 v-if="!is_approval" class="mx-4 font-sans text-xl flex justify-left font-bold">
            Upload Data
          </h2>
        </div>
        <div v-show="!is_to_upload">
          <h2 v-if="!is_approval" class="mx-4 font-sans text-xl flex justify-left font-bold">
            {{actionText==='Edit'?'Ubah':actionText}} Cuti / Ijin
          </h2>
          <h2 v-else class="mx-4 font-sans text-xl flex justify-left font-bold">
            Notifikasi Approval Cuti
          </h2>
        </div>


      </div>
      <!-- HEADER END -->


      <div class="grid <md:grid-cols-1 grid-cols-2 gap-2">
        <!-- START COLUMN -->
        <div>
          <label class="font-semibold">Nomor<span class="text-red-500 space-x-0 pl-0"></span></label>
          <FieldX :bind="{ readonly: true }" label="" class="w-full py-2 !mt-0" :value="values.nomor"
            :errorText="formErrors.nomor?'failed':''" @input="v=>values.nomor=v" :hints="formErrors.nomor"
            :check="false" label="" placeholder="Nomor" />
        </div>
        <div>
          <label class="font-semibold">Karyawan<span class="text-red-500 space-x-0 pl-0">*</span></label>
          <FieldPopup class="w-full py-2 !mt-0" :value="values.m_kary_id" @input="(v)=>values.m_kary_id=v"
            :errorText="formErrors.m_kary_id?'failed':''" :hints="formErrors.m_kary_id" valueField="id"
            displayField="nama_lengkap" @update:valueFull="(dt) => {
              $log('dt',dt)
                if (dt) {
                  values.total_bulan = dt.total_bulan
                  values.kary_nama = dt.nama_lengkap || ''
                  values.kary_nik = dt.nik || ''
                  values.m_dir_id = dt['m_dir.id'] ?? dt.m_dir_id ?? null
                } else {
                  values.m_dir_id = null
                }
              }" :api="{
                  url: `${store.server.url_backend}/operation/m_kary`,
                  headers: { 'Content-Type': 'Application/json', Authorization: `${store.user.token_type} ${store.user.token}`},
                  params: {
                    simplest:true,
                    scopes: 'landing',
                    searchfield:'id, nama_lengkap, nik, m_divisi.nama, m_zona.nama, m_dir.nama',
                  }
                }" placeholder="Pilih Karyawan" label="" :check="false" :columns="[
              {
                headerName: 'No',
                valueGetter: (p) => p.node.rowIndex + 1,
                width: 60,
                sortable: false, 
                resizable: false, 
                filter: false,
                cellClass: ['justify-center', 'bg-gray-50']
              },
              {
                flex: 1,
                field: 'kode',
                headerName: 'ID Karyawan',
                sortable: false, 
                resizable: true, 
                filter: 'ColFilter',
                cellClass: ['border-r', '!border-gray-200', 'justify-center']
              },
              {
                flex: 1,
                field: 'nama_lengkap',
                headerName: 'Nama',
                sortable: false, 
                resizable: true, 
                filter: 'ColFilter',
                cellClass: ['border-r', '!border-gray-200', 'justify-center']
              },         
              {
                flex: 1,
                field: 'm_dir.nama',
                headerName: 'Unit',
                sortable: false, 
                resizable: true, 
                filter: 'ColFilter',
                cellClass: ['border-r', '!border-gray-200', 'justify-center']
              },
              {
                flex: 1,
                field: 'm_divisi.nama',
                headerName: 'Jabatan',
                sortable: false, 
                resizable: true, 
                filter: 'ColFilter',
                cellClass: ['border-r', '!border-gray-200', 'justify-center']
              },                                       
            ]" />
        </div>
        <div>
          <label class="font-semibold">Alasan<span class="text-red-500 space-x-0 pl-0">*</span></label>
          <FieldSelect :bind="{ disabled: !actionText, clearable:false }" class="col-span-12 !mt-0 w-full"
            :value="values.alasan_id" @input="v=>values.alasan_id=v" :errorText="formErrors.alasan_id?'failed':''"
            :hints="formErrors.alasan_id" label="" placeholder="Alasan" valueField="id" displayField="value" :api="{
              url: `${store.server.url_backend}/operation/m_general`,
              headers: {
              'Content-Type': 'Application/json',
              Authorization: `${store.user.token_type} ${store.user.token}`
              },
              params: {
              simplest: true,
              transform: false,
              join: true,
              where:`this.group='ALASAN CUTI' AND this.is_active='true'`,
              selectfield: 'this.id, this.code, this.value, this.is_active'
              }
              }" :check="false" />
        </div>
        <div class="grid grid-cols-2 gap-2">
          <div>
            <label class="font-semibold">Unit<label class="text-red-500 space-x-0 pl-0"></label></label>
            <FieldSelect :bind="{ disabled: true, clearable:false }" class="w-full !mt-0"
              :value="values.m_dir_id" @input="v=>values.m_dir_id=v" :errorText="formErrors.m_dir_id?'failed':''"
              :hints="formErrors.m_dir_id" label="" placeholder="Unit" valueField="id" displayField="nama" :api="{
                url: `${store.server.url_backend}/operation/m_dir`,
                headers: {
                  'Content-Type': 'Application/json',
                  Authorization: `${store.user.token_type} ${store.user.token}`
                },
                params: {
                  simplest: true,
                  transform: false,
                  join: false,
                  paginate: 100
                }
              }" :check="false" />
          </div>
          <div>
            <label class="col-span-12">Status<label class="text-red-500 space-x-0 pl-0"></label></label>
            <FieldX :bind="{ readonly: true }" class="w-full !mt-0" :value="values.status"
              :errorText="formErrors.status?'failed':''" @input="v=>values.status=v" :hints="formErrors.status"
              :check="false" label="" placeholder="Tuliskan Status" />
          </div>
        </div>
        <!-- <div>
          <label class="font-semibold">Tipe Cuti<span class="text-red-500 space-x-0 pl-0">*</span></label>
          <FieldSelect :bind="{ disabled: !actionText, clearable:false }" class="col-span-12 !mt-0 w-full"
            :value="values.tipe_cuti_id" @input="v=>values.tipe_cuti_id=v"
            :errorText="formErrors.tipe_cuti_id?'failed':''" :hints="formErrors.tipe_cuti_id" label=""
            @update:valueFull="(e)=>{
              if(e.value?.toLowerCase() !== 'p24'){
                values.date_to = null
              }
              values.tipe_string = e.value
            }"
            placeholder="Tipe Cuti" valueField="id" displayField="value" :api="{
              url: `${store.server.url_backend}/operation/m_general`,
              headers: {
              'Content-Type': 'Application/json',
              Authorization: `${store.user.token_type} ${store.user.token}`
              },
              params: {
              simplest: true,
              transform: false,
              join: true,
              where:`this.group='TIPE CUTI' AND this.is_active='true'`,
              selectfield: 'this.id, this.code, this.value, this.is_active'
              }
              }" :check="false" />
        </div> -->

        <div>
          <label class="font-semibold">Tanggal Awal<label class="text-red-500 space-x-0 pl-0">*</label></label>
          <FieldX :bind="{ readonly: !actionText,disabled: !actionText }" type="date" class="w-full py-2 !mt-0"
            :value="values.date_from" label="" placeholder="Pilih Tanggal" :errorText="formErrors.date_from?'failed':''"
            @input="onDateChange" :hints="formErrors.date_from" :check="false" />
        </div>
        <div v-show="values.tipe_string?.toLowerCase() !== 'p24'">
          <label class="font-semibold">Tanggal Akhir<label class="text-red-500 space-x-0 pl-0">*</label></label>
          <FieldX :bind="{ readonly: !actionText,disabled: !actionText }" type="date" class="w-full py-2 !mt-0"
            :value="values.date_to" label="" placeholder="Pilih Tanggal" :errorText="formErrors.date_to?'failed':''"
            @input="v=>values.date_to=v" :hints="formErrors.date_to" :check="false" />
        </div>
        <div v-if="values.tipe_cuti_id === 15434">
          <label class="font-semibold">Waktu Awal<label class="text-red-500 space-x-0 pl-0"></label></label>
          <FieldX :bind="{ readonly: !actionText,disabled: !actionText }" type="time" class="w-full py-2 !mt-0"
            :value="values.time_from" label="" placeholder="Masukan Waktu" :errorText="formErrors.time_from?'failed':''"
            @input="v=>values.time_from=v" :hints="formErrors.time_from" :check="false" />
        </div>
        <div v-if="values.tipe_cuti_id === 15434">
          <label class="font-semibold">Waktu Akhir<label class="text-red-500 space-x-0 pl-0"></label></label>
          <FieldX :bind="{ readonly: !actionText,disabled: !actionText }" type="time" class="w-full py-2 !mt-0"
            :value="values.time_to" label="" placeholder="Masukan Waktu" :errorText="formErrors.time_to?'failed':''"
            @input="v=>values.time_to=v" :hints="formErrors.time_to" :check="false" />
        </div>

        <div v-if="is_approval && presensiTerlambat" class="col-span-full my-2">
          <p class="font-semibold">Presensi Masuk</p>
          <dl class="flex flex-wrap gap-x-6 gap-y-2 pt-1">
            <div>
              <dt>Jam Masuk Tercatat</dt>
              <dd>{{ presensiTerlambat.checkin_time ?? 'Belum tercatat' }}</dd>
            </div>
            <div>
              <dt>Jadwal Masuk</dt>
              <dd>{{ presensiTerlambat.waktu_mulai ?? 'Tidak tersedia' }}</dd>
            </div>
            <div>
              <dt>Selisih Keterlambatan</dt>
              <dd>{{ presensiTerlambat.terlambat_menit === null ? 'Tidak tersedia' : presensiTerlambat.terlambat_menit + ' menit' }}</dd>
            </div>
          </dl>
        </div>
        <p v-if="is_approval && cekBuktiCctv" class="col-span-full my-2">
          Cocokkan tanggal dan jam datang pada bukti CCTV dengan tanggal izin dan jadwal masuk sebelum memilih hasil approval.
        </p>

        <div>
          <label class="col-span-12">{{ cekBuktiCctv ? 'Bukti CCTV' : 'Surat Dokter' }}<label class="text-red-500 space-x-0 pl-0"></label></label>
          <FieldUpload class="w-full py-2 !mt-0" :bind="{ readonly: !actionText,disabled: !actionText }"
            :value="values.attachment" @input="(v)=>values.attachment=v" :maxSize="10"
            :reducerDisplay="val=>!val?null:val.split(':::')[val.split(':::').length-1]" :api="{
              url: `${store.server.url_backend}/operation/t_cuti/upload`,
              headers: { Authorization: `${store.user.token_type} ${store.user.token}`},
              params: { field: 'attachment' },
              onsuccess: response=>response,
              onerror:(error)=>{},
             }" :hints="formErrors.attachment" :placeholder="cekBuktiCctv ? 'Bukti CCTV' : 'Masukan Surat Dokter'" fa-icon="upload"
            accept="application/pdf" label="" :check="false" />

        </div>
        <div>
          <label class="col-span-12">Keterangan Cuti<label class="text-red-500 space-x-0 pl-0"></label></label>
          <FieldX :bind="{ readonly: !actionText }" type='textarea' class="w-full py-2 !mt-0" :value="values.keterangan"
            :errorText="formErrors.keterangan?'failed':''" @input="v=>values.keterangan=v"
            :hints="formErrors.keterangan" :check="false" label="" placeholder="Tuliskan keterangan" />
        </div>

        <div v-show="values.status === 'APPROVED'">
          <label class="col-span-12 font-semibold">Catatan Approval<label class="text-red-500 space-x-0 pl-0">*</label></label>
          <FieldSelect class="w-full py-2 !mt-0" :bind="{ readonly: !actionText,disabled: !actionText }" :value="values.approval_note" @input="v => values.approval_note = v"
            :errorText="formErrors.approval_note ? 'failed' : ''" :hints="formErrors.approval_note" valueField="key"
            displayField="key" :options="[
    { id: 100, key: 'Approve 100%' },
    { id: 75,  key: 'Approve 75%' },
    { id: 50,  key: 'Approve 50%' },
    { id: 50,  key: 'LATE/POTONG' }
  ]" placeholder="" fa-icon="" :check="false" />
        </div>
        <div v-show="values.status === 'REJECTED'">
          <label class="col-span-12 font-semibold">Catatan Approval<label class="text-red-500 space-x-0 pl-0">*</label></label>
         <FieldX  class="w-full py-2 !mt-0" :bind="{ readonly: true }" 
           :value="values.approval_note" :errorText="formErrors.approval_note?'failed':''"
           @input="v=>values.approval_note=v" :hints="formErrors.approval_note" 
           placeholder="" fa-icon="" :check="false"
         />
         
        </div>
        <div v-show="values.status === 'REVISED'">
          <label class="col-span-12 font-semibold">Catatan Approval<label class="text-red-500 space-x-0 pl-0">*</label></label>
         <FieldX  class="w-full py-2 !mt-0" :bind="{ readonly: true }" 
           :value="values.approval_note" :errorText="formErrors.approval_note?'failed':''"
           @input="v=>values.approval_note=v" :hints="formErrors.approval_note" 
           placeholder="" fa-icon="" :check="false"
         />
         
        </div>

        <!-- <div v-show="!actionText">
          <label class="col-span-12">Total pengajuan cuti<label class="text-red-500 space-x-0 pl-0"></label></label>
          <FieldX :bind="{  readonly: true }" class="w-full py-2 !mt-0" :value="values.interval"
            :errorText="formErrors.interval?'failed':''" @input="v=>values.interval=v" :hints="formErrors.interval"
            :check="false" label="" placeholder="Tuliskan Status" />
        </div> -->



        <div v-show="route.query.is_approval">
          <table class=" w-[100%] my-3 border">
            <tr class="border">
              <td class="border px-2 py-1 font-semibold">Nomor</td>
              <td class="border px-2 py-1">{{ values.approval?.nomor ?? '-' }}</td>
            </tr>
            <tr class="border">
              <td class="border px-2 py-1 font-semibold">Tanggal</td>
              <td class="border px-2 py-1">{{ values.approval?.created_at ?? '-' }}</td>
            </tr>
            <tr class="border">
              <td class="border px-2 py-1 font-semibold">Pemohon</td>
              <td class="border px-2 py-1">{{ values.approval?.creator ?? '-' }}</td>
            </tr>
            <tr class="border">
              <td class="border px-2 py-1 font-semibold">Status</td>
              <td class="border px-2 py-1">{{ values.approval?.status ?? '-' }}</td>
            </tr>
          </table>
        </div>
        <div class="">
          <table class=" w-[100%] my-3 ">
            <tr>
              <td class=" px-2 py-1">
                <button
                    v-show="route.query.is_approval"
                    @click="openModal(values?.trx?.id ?? 0)"
                    class="hover:text-blue-500">
                    <icon fa="table" size="sm"/>
                    Log Approval
                  </button>
              </td>
            </tr>
            <!-- <tr v-show="isFinish || isApproved">
                <td class=" px-2 py-1">
                  <button
                    @click="downloadDoc()" 
                    class="hover:text-blue-500">
                    <icon fa="download" size="sm"/>
                    Download .docx
                  </button>
                </td>
              </tr> -->
          </table>
        </div>
        <!-- <div class=""> 
            <table class=" w-[100%] my-3 ">
               <tr>
                <td class=" px-2 py-1">
                  <button
                    v-show="route.query.is_approval"
                    @click="openModal(values?.trx?.id ?? 0)" 
                    class="hover:text-blue-500">
                    <icon fa="table" size="sm"/>
                    Log Approval
                  </button>
                </td>
              </tr>
              <tr v-show="isFinish || isApproved">
                <td class=" px-2 py-1">
                  <button
                    @click="downloadDoc()" 
                    class="hover:text-blue-500">
                    <icon fa="download" size="sm"/>
                    Download .docx
                  </button>
                </td>
              </tr>
            </table>
          </div> -->


        <!-- END COLUMN -->
      </div>
      <!-- ACTION BUTTON START -->


      <!-- Modal Content -->
      <div v-show="modalOpen" class="fixed inset-0 flex items-center justify-center z-50">
        <div class="modal-overlay fixed inset-0 bg-black opacity-50"></div>
        <div class="modal-container bg-white  w-[70%] mx-auto rounded shadow-lg z-50 overflow-y-auto">
          <div class="modal-content py-4 text-left px-6">
            <!-- Modal Header -->
            <div class="modal-header flex items-center justify-between flex-wrap">
              <div class="flex items-center">
                <h3 class="text-xl font-semibold ml-2">Log Approval
                  <span v-if="!dataLog.items.length" class="!text-red-600"> | Belum ada log approval</span>
                </h3>
              </div>
            </div>

            <!-- Modal Body -->
            <div v-if="dataLog.items.length" class="modal-body">
              <table class="w-[100%] my-3 border">
                <thead>
                  <tr class="border">
                    <td class="border px-2 py-1 font-medium ">Urutan</td>
                    <td class="border px-2 py-1 font-medium ">Nomor Transaksi</td>
                    <td class="border px-2 py-1 font-medium ">Tipe Aksi</td>
                    <td class="border px-2 py-1 font-medium ">Tanggal Aksi </td>
                    <td class="border px-2 py-1 font-medium ">User Aksi</td>
                    <td class="border px-2 py-1 font-medium ">Catatan</td>
                  </tr>
                </thead>
                <tr class="border" v-for="d,i in dataLog.items" :key="i">
                  <td class="border px-2 py-1">{{ i+1 }}</td>
                  <td class="border px-2 py-1">{{ d.trx_nomor ?? '-' }}</td>
                  <td class="border px-2 py-1">{{ d.action_type ?? '-' }}</td>
                  <td class="border px-2 py-1">{{ d.action_at ?? '-' }}</td>
                  <td class="border px-2 py-1">{{ d.action_user ?? '-' }}</td>
                  <td class="border px-2 py-1">{{ d.action_note ?? '-' }}</td>
                </tr>
              </table>
            </div>
            <!-- Modal Footer -->
            <div class="modal-footer flex justify-end mt-2">
              <button @click="closeModal" class="modal-button bg-yellow-500 hover:bg-yellow-600 text-white font-semibold ml-2 px-2 py-1 rounded-sm">
          Tutup
        </button>
            </div>
          </div>
        </div>
      </div>

      <div class="flex flex-row justify-end space-x-[20px] mt-[1em]">
        <button v-show="route.query.is_approval" class="mx-1 bg-green-500 text-white hover:bg-green-600 rounded-[4px] px-[36.5px] py-[5px]" @click="onProcess('approve')">
              Approve
            </button>
        <button v-show="route.query.is_approval" class="mx-1 bg-rose-500 text-white hover:bg-rose-600 rounded-[4px] px-[36.5px] py-[5px]" @click="onProcess('reject')">
              Reject
            </button>
        <button v-show="route.query.is_approval" class="mx-1 bg-amber-500 text-white hover:bg-amber-600 rounded-[4px] px-[36.5px] py-[5px]" @click="onProcess('revise')">
              Revise
            </button>
        <button v-show="route.query.action?.toLowerCase() === 'verifikasi'" @click="posted" class="bg-orange-500 hover:bg-orange-600 text-white px-[36.5px] py-[5px] font-semibold rounded-[4px] ">
            Posted
          </button>
        <button v-show="actionText" @click="onSave" class="bg-[#10B981] hover:bg-[#0ea774] text-white px-[36.5px] py-[5px] font-semibold rounded-[4px]">
            Simpan
          </button>
      </div>
    </div>
  </div>
</div>
@endverbatim
@endif
