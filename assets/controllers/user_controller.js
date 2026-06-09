import { Controller } from '@hotwired/stimulus';

/*
 * The following line makes this controller "lazy": it won't be downloaded until needed
 * See https://github.com/symfony/stimulus-bridge#lazy-controllers
 */
export default class extends Controller {
    static targets = ['user', 'editor', 'newpass']
    static classes = ['verified', 'locked', 'editing']
    static values = {
        value: Object,
        actions: Array,
    }

    connect(){
        this.valueValue = JSON.parse(this.element.dataset.value);
        this.populate();
    }

    populate(){
        this.userTarget.innerHTML = this.valueValue.id;
        this.userTarget.title = this.valueValue.name;

        if(this.valueValue.status.verified){
            this.element.classList.add(this.verifiedClass);
        }else{
            this.element.classList.remove(this.verifiedClass);
        }

        if(this.valueValue.status.locked){
            this.element.classList.add(this.lockedClass);
        }else{
            this.element.classList.remove(this.lockedClass);
        }
    }

    clear(){
        this.userTarget.replaceChildren();
        this.userTarget.title = "";
        this.constructor.classes.forEach(c=>this.element.classList.remove(this[c + 'Class']))
    }

    editpass(){
        if(this.element.classList.contains(this.editingClass)){
            this.cancel();
            return;
        }
        fetch(this.valueValue.actions.password)
            .then(r=>r.text())
            .then(t=>{
                this.editorTarget.innerHTML = t;
                this.element.classList.add(this.editingClass);
                this.newpassTarget.focus();
            });
    }

    cancel(){
        this.editorTarget.innerHTML = "";
        this.element.classList.remove(this.editingClass);
    }

    submit(e){
        let dt = new FormData();
        dt.append(this.newpassTarget.name, this.newpassTarget.value);
        fetch(this.valueValue.actions.password,{
            method: 'POST',
            body: dt,
            credentials: 'same-origin'
        })
            .then(r=>{
                if(r.status == 204){
                    alert("Password saved.");
                    this.cancel();
                }else{
                    alert("Error saving password.");
                }
                return r.text();
            })
            .then(t=>{
                this.editorTarget.innerHTML = t;
            });
    }

    email(e){
        window.location.href = this.valueValue.actions.email;
    }

    lock(e){
        fetch(this.valueValue.actions.lock, {
            credentials: 'same-origin'
        })
            .then(r=>r.json())
            .then(j=>{
                this.element.dataset.value=JSON.stringify(j);
                this.connect();
            });
    }

    verify(e){
        fetch(this.valueValue.actions.verify, {
            credentials: 'same-origin'
        })
            .then(r=>r.text())
            .then(t=>alert(t));
    }
}
