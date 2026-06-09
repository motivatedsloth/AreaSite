import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['results', 'district', 'starttime', 'fetchdate', 'dow', 'template', 'loading', 'none', 'meeting', 'online', 'filters', 'north', 'south', 'east', 'west'];

    static values = {
        url: String,
        admin: Boolean
    }

    today = true;
    filters = [];
    timer;

    /**
     * fetch all meetings for a day from the server and load into results container
     */
    meetings(ev){
        if(ev) ev.preventDefault();

        const days = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
        let td = new Date();
        let fdt = new Date(this.fetchdateTarget.value + " 12:00:00");
        this.today = td.getDay() == fdt.getDay();
        this.dowTarget.textContent = days[fdt.getDay()];

        let fd;
        fd = new FormData();
        fd.append('date', this.fetchdateTarget.value);
        this.resultsTarget.replaceChildren();
        this.resultsTarget.append(this.loadingTarget.content.firstElementChild.cloneNode(true));
        fetch(this.urlValue, {method: "POST", body: fd}).then(r=>r.text()).then(j=>{
            this.resultsTarget.replaceChildren();
            this.resultsTarget.innerHTML = j;
            });
    }

    start(){
        if(!this.hasResultsTarget) return;
        if(this.hasAdminValue && this.adminValue){
            return;
        } 
        let el;
        if(this.resultsTarget.classList.contains("filtered")){
            el = this.resultsTarget.querySelector(".matching:not(.past, .out-of-bounds)");
        }else{
            el = this.resultsTarget.querySelector(".meeting:not(.past, .out-of-bounds)");
        }
        if(el){
            el.scrollIntoView({"block": "start", "container": "nearest", "behavior": "smooth"});
        }
    }

    bounds(ev){
        if(ev) ev.preventDefault();
        this.meetingTargets.forEach(el=>this.checkBounds(el));
        this.start();
    }

    checkBounds(el){
        if(
            el.dataset.longitude * 1 < this.westTarget.value  * 1
            || el.dataset.longitude * 1 > this.eastTarget.value * 1
            || el.dataset.latitude * 1 > this.northTarget.value * 1
            || el.dataset.latitude * 1 < this.southTarget.value * 1
        ){
            el.classList.add("out-of-bounds");
        }else{
            el.classList.remove("out-of-bounds");
        }
    }

    filter(ev){
        let selected = this.resultsTarget.querySelectorAll(".matching");
        selected.forEach(el=>{
            el.classList.remove("matching");
        });
        this.filters = [];

        let choices = this.filtersTarget.querySelectorAll("input:checked");
        choices.forEach((el)=>{
            let sel = "meeting-type-" + el.value.toLowerCase();
            this.filters.push(sel);
        });

        if(this.filters.length){
            this.resultsTarget.classList.add("filtered");
            this.filtersTarget.classList.add("filtered");
        }else{
            this.resultsTarget.classList.remove("filtered");
            this.filtersTarget.classList.remove("filtered");
        }

        if(ev.target.value = "virtual"){
            if(!ev.target.checked) this.bounds();
        }

        this.resultsTarget.querySelectorAll(".meeting").forEach(el=>this.checkFilters(el));
        this.start();
    }

    selectSibs(ev){
        let ctl = ev.target;
        let id = ev.target.parentElement.parentElement.dataset.meetingId;
        let sibs = this.resultsTarget.querySelectorAll('div[data-meeting-id="' + id + '"]');
        this.select(sibs, ctl.checked);
    }
    
    selectAll(ev){
        let ctl = ev.target;
        let mtgs = this.resultsTarget.querySelectorAll('.meeting:not(.out-of-bounds)');
        this.select(mtgs, ctl.checked);
    }

    /**
     * select or unselect meetings
     * @param {array} mtgs 
     * @param {bool} selected
     */
    select(mtgs, selected){
        mtgs.forEach((el)=>{
            if(selected){
                el.classList.add('selected');
                pinDown(markers.get(el), "green");
            }else{
                el.classList.remove('selected');
                pinDown(markers.get(el), "red");
            }
            el.querySelector('input[type="checkbox"]').checked = selected;
        });
    }

    accessibility(ev){
        let selected = this.resultsTarget.querySelectorAll('.selected');
        let ids = [];
        let url = ev.target.dataset.url;
        selected.forEach((el)=>{
            let id = el.dataset.meetingId;
            if(!ids.includes(id)) ids.push(id);
        });
        ids.forEach((id)=>{
            fetch(url.replace(-1, id), {method: "GET"}).then(r=>r.text()).then(j=>{
            });
        });
        setTimeout(()=>window.location.reload(), 500);
    } 

    district(ev){
        let selected = this.resultsTarget.querySelectorAll('.selected');
        let ids = [];
        let url = ev.target.dataset.url;
        let num = 0;
        let district = parseInt(this.districtTarget.value);
        if(isNaN(district) || district < 1 || district > 39){
            alert("invalid district " + district);
            return;
        } 
        selected.forEach((el)=>{
            let id = el.dataset.meetingId;
            if(!ids.includes(id)) ids.push(id);
        });
        ids.forEach((id)=>{
            fetch(url.replace(-1, id).replace(-2, district), {method: "GET"}).then(r=>r.text()).then(j=>{
            });
            num++;
            console.log("adding meeting " + id + " to district " + district);
        });
        alert("Done, added " + num + " meetings to district " + district);
        //setTimeout(()=>window.location.reload(), 500);
    } 

    checkFilters(el){
        if(this.filters.length){
            this.filters.forEach(cls=>{
                if(el.classList.contains(cls)){
                    if(cls == "meeting-type-virtual") el.classList.remove("out-of-bounds");
                    el.classList.add("matching");
                    markers.get(el).map = map;
                }else{
                    markers.get(el).map = null;
                }
            });
        }else{
            markers.get(el).map = map;
        }
    }

    fetchdateTargetConnected(el){
        this.meetings();
    }

    meetingTargetConnected(el){
        if(!this.hasStarttimeTarget) return;

        if(this.today){
            let st = this.starttimeTarget.value.split(":")[0] * 1;
            let hr = el.dataset.hour * 1;
            if(st > hr){
                el.classList.add("past");
            }else if(st = hr){
                el.classList.add("current");
            }else{
                el.classList.add("upcoming");
            }         
        }

        this.checkBounds(el);

        if(typeof setMarker === "undefined") return;
        let pos = { lat: el.dataset.latitude * 1, lng: el.dataset.longitude * 1 };
        setMarker( pos, el.querySelector(".meeting-name a").textContent, el);
        el.addEventListener('mouseenter', (ev)=>{
            pinUp(markers.get(ev.target));
            ev.target.classList.add("highlight");
        });
        el.addEventListener('mouseleave', (ev)=>{
            pinDown(markers.get(ev.target), ev.target.classList.contains('selected') ? "green" : "red" );
            ev.target.classList.remove("highlight");
        });

        clearTimeout(this.timer);
        this.timer = setTimeout(this.start, 250);
    }

    meetingTargetDisconnected(el){
        if(typeof setMarker === "undefined") return;
        let mrk = markers.get(el);
        mrk.map = null;
        markers.delete(el);

    }
            
    onlineTargetConnected(el){
        this.meetings();
    }
}
