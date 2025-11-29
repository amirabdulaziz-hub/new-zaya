let newQrScanner = null;
let qrScanner = null;
let qrTargetPartNumber = null;

function openAddScanModal() {
  document.getElementById('addScanModal').classList.remove('hidden');
  document.getElementById('addScanStep1').classList.remove('hidden');
  document.getElementById('addScanNew').classList.add('hidden');
  document.getElementById('addScanExisting').classList.add('hidden');
}
function closeAddScanModal() {
  document.getElementById('addScanModal').classList.add('hidden');
  stopNewQrScan();
  closeQrModal();
  if (typeof updateShelves === 'function') updateShelves();
}
function backToAddScanStep1() {
  document.getElementById('addScanStep1').classList.remove('hidden');
  document.getElementById('addScanNew').classList.add('hidden');
  document.getElementById('addScanExisting').classList.add('hidden');
  stopNewQrScan();
}
function showAddNewProduct() {
  document.getElementById('addScanStep1').classList.add('hidden');
  document.getElementById('addScanNew').classList.remove('hidden');
  document.getElementById('addScanExisting').classList.add('hidden');
  startNewQrScan();
}
function showAddExistingProduct() {
  document.getElementById('addScanStep1').classList.add('hidden');
  document.getElementById('addScanNew').classList.add('hidden');
  document.getElementById('addScanExisting').classList.remove('hidden');
  renderExistingList();
}

// ------ New Product Flow ------
function startNewQrScan() {
  document.getElementById('newProductForm').classList.add('hidden');
  document.getElementById('new-qr-msg').textContent = '';
  if (newQrScanner) {
    newQrScanner.stop().then(() => startNewQrScanReal());
  } else {
    startNewQrScanReal();
  }
}
function startNewQrScanReal() {
  newQrScanner = new Html5Qrcode("new-qr-reader");
  newQrScanner.start(
    { facingMode: "environment" },
    { fps: 10, qrbox: 200 },
    onNewScanSuccess,
    () => {}
  );
}
function stopNewQrScan() {
  if (newQrScanner) {
    newQrScanner.stop().then(() => {
      newQrScanner.clear();
      newQrScanner = null;
    });
  }
  document.getElementById('new-qr-reader').innerHTML = "";
  document.getElementById('newProductForm').classList.add('hidden');
}
function onNewScanSuccess(decodedText, decodedResult) {
  let partNumber = decodedText;
  try {
    const obj = JSON.parse(decodedText);
    partNumber = obj.partNumber || decodedText;
  } catch {}
  fillNewProductForm(partNumber);
  stopNewQrScan();
}
function fillNewProductForm(partNumber) {
  document.getElementById('newPartNumber').value = partNumber;
  document.getElementById('newPartNumberDisplay').value = partNumber;
  document.getElementById('newPartName').value = '';
  document.getElementById('newCost').value = '';
  document.getElementById('newSellingPrice').value = '';
  document.getElementById('newAvailability').value = '';
  document.getElementById('newStockStatus').value = '';
  document.getElementById('newProductForm').classList.remove('hidden');
}
document.getElementById('newProductForm').onsubmit = function(e) {
  e.preventDefault();
  const partNumber = document.getElementById('newPartNumber').value;
  const shelves = JSON.parse(localStorage.getItem('shelves')) || [];
  if (shelves.find(item => item.partNumber === partNumber)) {
    alert("Product with this part number already exists in shelf!");
    return false;
  }
  const newProduct = {
    partName: document.getElementById('newPartName').value,
    partNumber: partNumber,
    cost: parseFloat(document.getElementById('newCost').value),
    sellingPrice: parseFloat(document.getElementById('newSellingPrice').value),
    availability: parseInt(document.getElementById('newAvailability').value),
    stockStatus: document.getElementById('newStockStatus').value,
    registeredByScan: true
  };
  shelves.push(newProduct);
  localStorage.setItem('shelves', JSON.stringify(shelves));
  alert("New product registered by scan successfully!");
  this.reset();
  closeAddScanModal();
};

// ------ Existing Product Flow ------
function renderExistingList() {
  const shelves = JSON.parse(localStorage.getItem('shelves')) || [];
  const products = shelves.filter(item => !item.registeredByScan);
  const div = document.getElementById('existing-list');
  if (products.length === 0) {
    div.innerHTML = "<p class='text-center text-gray-500'>All products already registered by scan.</p>";
    return;
  }
  div.innerHTML = `<table class="min-w-full border">
    <thead><tr class="bg-blue-500 text-white">
      <th class="py-2 px-4">Part Name</th>
      <th class="py-2 px-4">Part Number</th>
      <th class="py-2 px-4">Action</th>
    </tr></thead>
    <tbody>
    ${products.map(item => `
      <tr>
        <td class="py-2 px-4">${item.partName}</td>
        <td class="py-2 px-4">${item.partNumber}</td>
        <td class="py-2 px-4">
          <button class="bg-green-500 hover:bg-green-700 text-white px-3 py-1 rounded"
            onclick="openQrModalForProduct('${item.partNumber}','${encodeURIComponent(item.partName)}')">
            Register by Scan
          </button>
        </td>
      </tr>
    `).join('')}
    </tbody>
  </table>`;
}

// Existing product QR scan
function openQrModalForProduct(partNumber, partNameEnc) {
  qrTargetPartNumber = partNumber;
  document.getElementById('qrProdName').textContent = decodeURIComponent(partNameEnc);
  document.getElementById('qr-msg').textContent = '';
  document.getElementById('qr-modal-bg').classList.remove('hidden');
  if (qrScanner) {
    qrScanner.stop().then(() => startQrScanner());
  } else {
    startQrScanner();
  }
}
function startQrScanner() {
  qrScanner = new Html5Qrcode("qr-reader");
  qrScanner.start(
    { facingMode: "environment" },
    { fps: 10, qrbox: 200 },
    onExistingScanSuccess,
    () => {}
  );
}
function closeQrModal() {
  if (qrScanner) {
    qrScanner.stop().then(() => {
      qrScanner.clear();
      qrScanner = null;
    });
  }
  document.getElementById('qr-modal-bg').classList.add('hidden');
  document.getElementById('qr-reader').innerHTML = "";
}
function onExistingScanSuccess(decodedText, decodedResult) {
  let scannedPartNumber = decodedText;
  try {
    const obj = JSON.parse(decodedText);
    scannedPartNumber = obj.partNumber || decodedText;
  } catch {}
  if (scannedPartNumber == qrTargetPartNumber) {
    // Register by scan
    const shelves = JSON.parse(localStorage.getItem('shelves')) || [];
    const idx = shelves.findIndex(item => item.partNumber === qrTargetPartNumber);
    if (idx !== -1) {
      shelves[idx].registeredByScan = true;
      localStorage.setItem('shelves', JSON.stringify(shelves));
      closeQrModal();
      renderExistingList();
      alert("Product registered by scan successfully!");
      if (typeof updateShelves === 'function') updateShelves();
    }
  } else {
    document.getElementById('qr-msg').textContent = "Scanned QR does not match this product!";
  }
}

window.openAddScanModal = openAddScanModal;