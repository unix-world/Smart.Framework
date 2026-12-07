
// UI Table Sortable Rows (SmartLightUI)
// (c) 2015-present unix-world.org
// License: BSD
// v.20261207

// DEPENDS: smartJ$Utils, smartJ$Dom | jQuery

//==================================================================
//==================================================================

//================== [ES6]

const smartJ$UiTableRowsReorder = class{constructor(){ // OBJECT CLASS
	'use strict';
	const _N$ = 'smartJ$UiTableRowsReorder';
	const VER = 'r.20261207';

	// :: static
	const _C$ = this; // self referencing

	const _p$ = console;

	const _Utils$ = smartJ$Utils;
	const _Dom$ = smartJ$Dom;
	const $ = _Dom$.$; // esQuery
//	const $ = jQuery; // replaced by esQuery

	const dEBUG = false;

	let isDragActive = false;
	let dragged = null;

	const fxDragStart = (evt) => {
		//--
		if(!isDragActive) {
			return;
		} //end if
		//--
		const el = evt.currentTarget;
		//--
		dragged = el;
		//--
		$(el).addClass('dragging');
		//--
	}; //END
	// no export

	const fxDragEnd = (evt) => {
		//--
		if(!isDragActive) {
			return;
		} //end if
		//--
		const el = evt.currentTarget;
		//--
		$(el).removeClass('dragging');
		//--
	}; //END
	// no export

	const fxDragOver = (evt) => {
		//--
		evt.preventDefault(); // required, or drop never fires
		//--
		if(!isDragActive) {
			return;
		} //end if
		//--
		const el = evt.currentTarget;
		//--
		const rect = el.getBoundingClientRect();
		const after = evt.clientY > rect.top + Math.ceil(rect.height / 2);
		//--
		const tbody = $(el).parent('tbody').get(0);
		//--
		tbody.insertBefore(dragged, after ? el.nextSibling : el);
		//--
	}; //END
	// no export

	const toggleDraggableRows = (tblId) => {
		//--
		const _m$ = 'toggleDraggableRows';
		//--
		tblId = _Utils$.create_htmid(_Utils$.stringPureVal(tblId, true));
		if(tblId === '') {
			_p$.error(_N$, _m$, 'Table ID is Empty or Invalid');
			return null;
		} //end if
		//--
		const $table = $('table#' + tblId);
		if($table.length <= 0) {
			_p$.error(_N$, _m$, 'Table DOM Element Not Found:', tblId);
			return null;
		} //end if
		//--
		const $tbody = $table.find('tbody').first();
		if($tbody.length <= 0) {
			_p$.error(_N$, _m$, 'Table Body DOM Element Not Found:', tblId);
			return null;
		} //end if
		const tbody = $tbody.get(0);
		//--
		const $rows = $tbody.children('tr');
		if($rows.length <= 0) {
			if(dEBUG) {
				_p$.warn(_N$, _m$, 'Table Body DOM Element contains no rows:', tblId);
			} //end if
			return null;
		} //end if
		//--
		isDragActive = ! isDragActive;
		//--
		$rows.each((i, row) => { // init
			//--
			const $row = $(row);
			//--
			if($row.is('tr')) {
				//--
				if(isDragActive === true) {
					//--
					$row.attr('draggable', 'true').css({'cursor':'move'});
					//--
					$row.on('dragstart', fxDragStart);
					//--
					$row.on('dragend', fxDragEnd);
					//--
					$row.on('dragover', fxDragOver);
					//--
				} else {
					//--
					$row.off('dragover', fxDragOver);
					//--
					$row.off('dragend', fxDragEnd);
					//--
					$row.off('dragstart', fxDragStart);
					//--
					$row.removeAttr('draggable').css({'cursor':'default'});
					//--
				} //end if else
				//--
			} //end if
			//--
		});
		//--
		return !! isDragActive;
		//--
	}; //END
	//--
	_C$.toggleDraggableRows = toggleDraggableRows; // export

	//-- lock
	Object.seal(_C$);
	Object.freeze(_C$);
	//-- #

}}; //END CLASS
Object.seal(smartJ$UiTableRowsReorder);
Object.freeze(smartJ$UiTableRowsReorder);

window.smartJ$UiTableRowsReorder = smartJ$UiTableRowsReorder; // global export

//==================================================================
//==================================================================

// #END
