import './bootstrap';

import {
    Activity,
    Bed,
    CalendarCheck,
    CheckCircle2,
    Clock,
    CreditCard,
    HeartPulse,
    LogOut,
    MessageSquare,
    Plus,
    RefreshCw,
    Search,
    ShieldCheck,
    Stethoscope,
    UserRound,
    UsersRound,
} from 'lucide-react';
import { StrictMode, useEffect, useMemo, useState } from 'react';
import { createRoot } from 'react-dom/client';

const emptyPatient = {
    first_name: '',
    last_name: '',
    date_of_birth: '',
    gender: 'male',
    blood_group: '',
    phone: '',
    email: '',
    address: '',
    emergency_contact_name: '',
    emergency_contact_phone: '',
    allergies: '',
};

const emptyAppointment = {
    patient_id: '',
    doctor_id: '',
    appointment_at: '',
    type: 'consultation',
    reason: '',
};

const emptyPublicRequest = {
    doctor_id: '',
    patient_name: '',
    patient_email: '',
    patient_phone: '',
    date_of_birth: '',
    gender: 'other',
    preferred_at: '',
    message: '',
};

function App() {
    const path = window.location.pathname;

    if (path.startsWith('/admin')) {
        return <AdminPanel />;
    }

    if (path.startsWith('/doctor')) {
        return <DoctorPanel />;
    }

    return <PublicSite />;
}

function PublicSite() {
    const [doctors, setDoctors] = useState([]);
    const [departments, setDepartments] = useState([]);
    const [requests, setRequests] = useState([]);
    const [form, setForm] = useState(emptyPublicRequest);
    const [statusSearch, setStatusSearch] = useState('');
    const [message, setMessage] = useState('');

    const groupedRequests = useMemo(() => {
        const term = statusSearch.toLowerCase().trim();
        const filtered = term
            ? requests.filter((request) =>
                [request.patient_name, request.patient_phone, request.patient_email, request.doctor?.name]
                    .filter(Boolean)
                    .some((value) => value.toLowerCase().includes(term)),
            )
            : requests;

        return filtered.reduce((groups, request) => {
            const dateKey = formatDate(request.scheduled_at || request.preferred_at);
            groups[dateKey] = [...(groups[dateKey] ?? []), request];

            return groups;
        }, {});
    }, [requests, statusSearch]);

    useEffect(() => {
        loadPublicData();
    }, []);

    async function loadPublicData() {
        const [doctorResponse, departmentResponse, requestResponse] = await Promise.all([
            axios.get('/api/doctors'),
            axios.get('/api/departments'),
            axios.get('/appointment-requests'),
        ]);

        setDoctors(doctorResponse.data);
        setDepartments(departmentResponse.data);
        setRequests(requestResponse.data);
    }

    async function submitRequest(event) {
        event.preventDefault();
        const response = await axios.post('/appointment-requests', form);
        setMessage(response.data.message);
        setStatusSearch(form.patient_phone);
        setForm(emptyPublicRequest);
        await loadPublicData();
    }

    return (
        <main className="min-h-screen bg-[#f7fafc] text-slate-950">
            <Header
                title="CityCare Hospital"
                subtitle="Public appointment request portal"
                actions={
                    <>
                        <a className="nav-link" href="/doctor">Doctor Login</a>
                        <a className="nav-link" href="/admin">Admin Panel</a>
                    </>
                }
            />

            <section className="mx-auto grid max-w-7xl gap-6 px-5 py-6 lg:grid-cols-[0.95fr_1.05fr]">
                <div className="grid content-start gap-6">
                    <section className="rounded-md border border-slate-200 bg-white p-6 shadow-sm">
                        <p className="mb-2 text-sm font-semibold uppercase tracking-wide text-teal-700">Open for public visitors</p>
                        <h1 className="text-3xl font-semibold tracking-normal text-slate-950">Request an appointment without creating an account.</h1>
                        <p className="mt-3 text-slate-600">Share your details, choose a doctor, and send your message. The doctor can confirm the requested time or suggest another slot from the doctor panel.</p>
                    </section>

                    <Panel title="Departments">
                        <div className="grid gap-3 sm:grid-cols-2">
                            {departments.map((department) => (
                                <div className="rounded-md border border-slate-200 bg-white p-4" key={department.id}>
                                    <p className="font-semibold">{department.name}</p>
                                    <p className="mt-1 text-sm text-slate-500">{department.description}</p>
                                </div>
                            ))}
                        </div>
                    </Panel>
                </div>

                <Panel title="Book Appointment Request">
                    {message ? <Notice>{message}</Notice> : null}
                    <form className="grid gap-4 sm:grid-cols-2" onSubmit={submitRequest}>
                        <Select label="Doctor" value={form.doctor_id} onChange={(value) => setForm({ ...form, doctor_id: value })} options={doctors.map((doctor) => ({ label: `${doctor.name} (${doctor.specialization})`, value: doctor.id }))} required />
                        <Input label="Preferred date and time" type="datetime-local" value={form.preferred_at} onChange={(value) => setForm({ ...form, preferred_at: value })} required />
                        <Input label="Full name" value={form.patient_name} onChange={(value) => setForm({ ...form, patient_name: value })} required />
                        <Input label="Phone" value={form.patient_phone} onChange={(value) => setForm({ ...form, patient_phone: value })} required />
                        <Input label="Email" type="email" value={form.patient_email} onChange={(value) => setForm({ ...form, patient_email: value })} />
                        <Input label="Date of birth" type="date" value={form.date_of_birth} onChange={(value) => setForm({ ...form, date_of_birth: value })} />
                        <Select label="Gender" value={form.gender} onChange={(value) => setForm({ ...form, gender: value })} options={['male', 'female', 'other']} />
                        <label className="grid gap-1 sm:col-span-2">
                            <span className="text-sm font-medium text-slate-700">Message for doctor</span>
                            <textarea className="min-h-28 rounded-md border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-teal-600" value={form.message} onChange={(event) => setForm({ ...form, message: event.target.value })} required />
                        </label>
                        <button className="inline-flex h-10 items-center justify-center gap-2 rounded-md bg-teal-600 px-4 text-sm font-semibold text-white sm:col-span-2">
                            <MessageSquare size={16} />
                            Send Request
                        </button>
                    </form>
                </Panel>
            </section>

            <section className="mx-auto max-w-7xl px-5 pb-8">
                <Panel title="Public Appointment Status">
                    <div className="mb-4 flex flex-col gap-3 sm:flex-row">
                        <SearchBox value={statusSearch} onChange={setStatusSearch} placeholder="Search by name, phone, email, doctor" className="" />
                        <button className="secondary-button h-10 shrink-0" onClick={loadPublicData}>
                            <RefreshCw size={16} />
                            Refresh
                        </button>
                    </div>
                    <PublicStatusList groupedRequests={groupedRequests} />
                </Panel>
            </section>
        </main>
    );
}

function AdminPanel() {
    const [admin, setAdmin] = useState(null);
    const [login, setLogin] = useState({ email: 'admin@hms.test', password: 'password' });
    const [dashboard, setDashboard] = useState(null);
    const [patients, setPatients] = useState([]);
    const [doctors, setDoctors] = useState([]);
    const [requests, setRequests] = useState([]);
    const [patientForm, setPatientForm] = useState(emptyPatient);
    const [appointmentForm, setAppointmentForm] = useState(emptyAppointment);
    const [search, setSearch] = useState('');
    const [message, setMessage] = useState('');

    const filteredPatients = useMemo(() => {
        const term = search.toLowerCase().trim();

        if (!term) {
            return patients;
        }

        return patients.filter((patient) =>
            [patient.patient_no, patient.full_name, patient.phone, patient.email]
                .filter(Boolean)
                .some((value) => value.toLowerCase().includes(term)),
        );
    }, [patients, search]);

    async function loadAdminSession() {
        const response = await axios.get('/admin/session');
        setAdmin(response.data.admin);
        if (response.data.admin) {
            await loadAdminData();
        }
    }

    async function loadAdminData() {
        const [dashboardResponse, patientsResponse, doctorsResponse, requestsResponse] = await Promise.all([
            axios.get('/api/dashboard'),
            axios.get('/api/patients'),
            axios.get('/api/doctors'),
            axios.get('/admin/appointment-requests'),
        ]);

        setDashboard(dashboardResponse.data);
        setPatients(patientsResponse.data.data ?? patientsResponse.data);
        setDoctors(doctorsResponse.data);
        setRequests(requestsResponse.data);
    }

    useEffect(() => {
        loadAdminSession();
    }, []);

    async function signIn(event) {
        event.preventDefault();
        const response = await axios.post('/admin/login', login);
        setAdmin(response.data.admin);
        setMessage('Admin login successful.');
        await loadAdminData();
    }

    async function signOut() {
        await axios.post('/admin/logout');
        setAdmin(null);
        setMessage('');
    }

    async function createPatient(event) {
        event.preventDefault();
        await axios.post('/api/patients', patientForm);
        setPatientForm(emptyPatient);
        setMessage('Patient registered successfully.');
        await loadAdminData();
    }

    async function createAppointment(event) {
        event.preventDefault();
        await axios.post('/api/appointments', appointmentForm);
        setAppointmentForm(emptyAppointment);
        setMessage('Appointment booked successfully.');
        await loadAdminData();
    }

    if (!admin) {
        return <LoginScreen title="Admin Panel" subtitle="Use admin@hms.test / password" icon={ShieldCheck} login={login} setLogin={setLogin} onSubmit={signIn} />;
    }

    const stats = dashboard?.stats ?? {};

    return (
        <main className="min-h-screen bg-[#f4f7fb] text-slate-950">
            <Header
                title="Admin Panel"
                subtitle={`Signed in as ${admin.name}`}
                actions={
                    <>
                        <a className="nav-link" href="/">Public Site</a>
                        <a className="nav-link" href="/doctor">Doctor Panel</a>
                        <button className="icon-button" onClick={signOut} title="Logout">
                            <LogOut size={16} />
                        </button>
                    </>
                }
            />

            <section className="mx-auto grid max-w-7xl gap-6 px-5 py-6">
                {message ? <Notice>{message}</Notice> : null}

                <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-6">
                    <Stat icon={UsersRound} label="Patients" value={stats.patients} />
                    <Stat icon={Stethoscope} label="Doctors" value={stats.doctors} />
                    <Stat icon={CalendarCheck} label="Today" value={stats.appointments_today} />
                    <Stat icon={Activity} label="Admitted" value={stats.admitted} />
                    <Stat icon={Bed} label="Rooms" value={stats.available_rooms} />
                    <Stat icon={CreditCard} label="Pending Bills" value={stats.pending_invoices} />
                </div>

                <div className="grid gap-6 lg:grid-cols-[1.15fr_0.85fr]">
                    <Panel title="Register Patient">
                        <form className="grid gap-4 sm:grid-cols-2" onSubmit={createPatient}>
                            <Input label="First name" value={patientForm.first_name} onChange={(value) => setPatientForm({ ...patientForm, first_name: value })} required />
                            <Input label="Last name" value={patientForm.last_name} onChange={(value) => setPatientForm({ ...patientForm, last_name: value })} required />
                            <Input label="Date of birth" type="date" value={patientForm.date_of_birth} onChange={(value) => setPatientForm({ ...patientForm, date_of_birth: value })} required />
                            <Select label="Gender" value={patientForm.gender} onChange={(value) => setPatientForm({ ...patientForm, gender: value })} options={['male', 'female', 'other']} />
                            <Input label="Blood group" value={patientForm.blood_group} onChange={(value) => setPatientForm({ ...patientForm, blood_group: value })} />
                            <Input label="Phone" value={patientForm.phone} onChange={(value) => setPatientForm({ ...patientForm, phone: value })} required />
                            <Input label="Email" type="email" value={patientForm.email} onChange={(value) => setPatientForm({ ...patientForm, email: value })} />
                            <Input label="Emergency phone" value={patientForm.emergency_contact_phone} onChange={(value) => setPatientForm({ ...patientForm, emergency_contact_phone: value })} />
                            <TextArea label="Address" value={patientForm.address} onChange={(value) => setPatientForm({ ...patientForm, address: value })} />
                            <button className="primary-button sm:col-span-2">
                                <Plus size={16} />
                                Save Patient
                            </button>
                        </form>
                    </Panel>

                    <Panel title="Book Appointment">
                        <form className="grid gap-4" onSubmit={createAppointment}>
                            <Select label="Patient" value={appointmentForm.patient_id} onChange={(value) => setAppointmentForm({ ...appointmentForm, patient_id: value })} options={patients.map((patient) => ({ label: `${patient.patient_no} - ${patient.full_name}`, value: patient.id }))} required />
                            <Select label="Doctor" value={appointmentForm.doctor_id} onChange={(value) => setAppointmentForm({ ...appointmentForm, doctor_id: value })} options={doctors.map((doctor) => ({ label: `${doctor.name} (${doctor.specialization})`, value: doctor.id }))} required />
                            <Input label="Date and time" type="datetime-local" value={appointmentForm.appointment_at} onChange={(value) => setAppointmentForm({ ...appointmentForm, appointment_at: value })} required />
                            <Select label="Type" value={appointmentForm.type} onChange={(value) => setAppointmentForm({ ...appointmentForm, type: value })} options={['consultation', 'follow_up', 'emergency', 'procedure']} />
                            <Input label="Reason" value={appointmentForm.reason} onChange={(value) => setAppointmentForm({ ...appointmentForm, reason: value })} />
                            <button className="dark-button">
                                <CalendarCheck size={16} />
                                Book Appointment
                            </button>
                        </form>
                    </Panel>
                </div>

                <div className="grid gap-6 lg:grid-cols-[1fr_1fr]">
                    <Panel title="Public Requests">
                        <RequestList requests={requests} />
                    </Panel>

                    <Panel title="Patients">
                        <SearchBox value={search} onChange={setSearch} />
                        <PatientList patients={filteredPatients} />
                    </Panel>
                </div>
            </section>
        </main>
    );
}

function DoctorPanel() {
    const [doctor, setDoctor] = useState(null);
    const [login, setLogin] = useState({ email: 'asha.mehta@hms.test', password: 'password' });
    const [requests, setRequests] = useState([]);
    const [appointments, setAppointments] = useState([]);
    const [message, setMessage] = useState('');

    async function loadDoctorSession() {
        const response = await axios.get('/doctor/session');
        setDoctor(response.data.doctor);
        if (response.data.doctor) {
            await loadDoctorData();
        }
    }

    async function loadDoctorData() {
        const [requestsResponse, appointmentsResponse] = await Promise.all([
            axios.get('/doctor/requests'),
            axios.get('/doctor/appointments'),
        ]);
        setRequests(requestsResponse.data);
        setAppointments(appointmentsResponse.data);
    }

    useEffect(() => {
        loadDoctorSession();
    }, []);

    async function signIn(event) {
        event.preventDefault();
        setMessage('');

        try {
            const response = await axios.post('/doctor/login', login);
            setDoctor(response.data.doctor);
            setMessage('Doctor login successful.');
            await loadDoctorData();
        } catch (error) {
            setMessage(error.response?.data?.message ?? 'Unable to login. Please try again.');
        }
    }

    async function signOut() {
        await axios.post('/doctor/logout');
        setDoctor(null);
        setMessage('');
    }

    async function scheduleRequest(requestId, payload) {
        await axios.patch(`/doctor/requests/${requestId}/schedule`, payload);
        setMessage('Appointment request updated.');
        await loadDoctorData();
    }

    if (!doctor) {
        return <LoginScreen title="Doctor Panel" subtitle="Try asha.mehta@hms.test / password" icon={Stethoscope} login={login} setLogin={setLogin} onSubmit={signIn} message={message} />;
    }

    return (
        <main className="min-h-screen bg-[#f4f7fb] text-slate-950">
            <Header
                title="Doctor Panel"
                subtitle={`${doctor.name} - ${doctor.specialization}`}
                actions={
                    <>
                        <a className="nav-link" href="/">Public Site</a>
                        <a className="nav-link" href="/admin">Admin Panel</a>
                        <button className="icon-button" onClick={signOut} title="Logout">
                            <LogOut size={16} />
                        </button>
                    </>
                }
            />

            <section className="mx-auto grid max-w-7xl gap-6 px-5 py-6">
                {message ? <Notice>{message}</Notice> : null}

                <div className="grid gap-6 lg:grid-cols-[1fr_0.9fr]">
                    <Panel title="Appointment Requests">
                        <div className="grid gap-4">
                            {requests.map((request) => (
                                <DoctorRequestCard key={request.id} request={request} onSubmit={scheduleRequest} />
                            ))}
                            {requests.length === 0 ? <EmptyText>No public appointment requests yet.</EmptyText> : null}
                        </div>
                    </Panel>

                    <Panel title="My Schedule">
                        <div className="grid gap-3">
                            {appointments.map((appointment) => (
                                <div className="rounded-md border border-slate-200 bg-white p-4" key={appointment.id}>
                                    <div className="flex items-start justify-between gap-3">
                                        <div>
                                            <p className="font-semibold">{appointment.patient.full_name}</p>
                                            <p className="text-sm text-slate-500">{formatDateTime(appointment.appointment_at)}</p>
                                            <p className="mt-1 text-sm text-slate-600">{appointment.reason}</p>
                                        </div>
                                        <StatusBadge status={appointment.status} />
                                    </div>
                                </div>
                            ))}
                            {appointments.length === 0 ? <EmptyText>No appointments scheduled.</EmptyText> : null}
                        </div>
                    </Panel>
                </div>
            </section>
        </main>
    );
}

function DoctorRequestCard({ request, onSubmit }) {
    const defaultTime = toLocalDateTime(request.scheduled_at || request.preferred_at);
    const [scheduledAt, setScheduledAt] = useState(defaultTime);
    const [doctorMessage, setDoctorMessage] = useState(request.doctor_message ?? '');

    return (
        <div className="rounded-md border border-slate-200 bg-white p-4">
            <div className="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p className="font-semibold">{request.patient_name}</p>
                    <p className="text-sm text-slate-500">{request.patient_phone} · Preferred {formatDateTime(request.preferred_at)}</p>
                </div>
                <StatusBadge status={request.status} />
            </div>
            <p className="mt-3 rounded-md bg-slate-50 p-3 text-sm text-slate-700">{request.message}</p>
            <div className="mt-4 grid gap-3 sm:grid-cols-2">
                <Input label="Schedule or change time" type="datetime-local" value={scheduledAt} onChange={setScheduledAt} />
                <Input label="Message to patient" value={doctorMessage} onChange={setDoctorMessage} />
            </div>
            <div className="mt-4 flex flex-wrap gap-2">
                <button className="primary-button" onClick={() => onSubmit(request.id, { scheduled_at: scheduledAt, status: request.appointment_id ? 'rescheduled' : 'scheduled', doctor_message: doctorMessage })}>
                    <CheckCircle2 size={16} />
                    {request.appointment_id ? 'Change Time' : 'Schedule'}
                </button>
                <button className="secondary-button" onClick={() => onSubmit(request.id, { scheduled_at: scheduledAt, status: 'declined', doctor_message: doctorMessage || 'Please choose another time.' })}>
                    Decline
                </button>
            </div>
        </div>
    );
}

function LoginScreen({ title, subtitle, icon: Icon, login, setLogin, onSubmit, message = '' }) {
    return (
        <main className="grid min-h-screen place-items-center bg-[#f4f7fb] px-5 text-slate-950">
            <section className="w-full max-w-md rounded-md border border-slate-200 bg-white p-6 shadow-sm">
                <span className="mb-4 grid h-12 w-12 place-items-center rounded-md bg-teal-600 text-white">
                    <Icon size={24} />
                </span>
                <h1 className="text-2xl font-semibold">{title}</h1>
                <p className="mt-1 text-sm text-slate-500">{subtitle}</p>
                {message ? <Notice>{message}</Notice> : null}
                <form className="mt-6 grid gap-4" onSubmit={onSubmit}>
                    <Input label="Email" type="email" value={login.email} onChange={(value) => setLogin({ ...login, email: value })} required />
                    <Input label="Password" type="password" value={login.password} onChange={(value) => setLogin({ ...login, password: value })} required />
                    <button className="dark-button">Login</button>
                </form>
                <a className="mt-4 inline-block text-sm font-medium text-teal-700" href="/">Back to public site</a>
            </section>
        </main>
    );
}

function RequestList({ requests }) {
    return (
        <div className="grid gap-3">
            {requests.map((request) => (
                <div className="rounded-md border border-slate-200 bg-white p-4" key={request.id}>
                    <div className="flex items-start justify-between gap-3">
                        <div>
                            <p className="font-semibold">{request.patient_name}</p>
                            <p className="text-sm text-slate-500">{request.doctor.name} · {formatDateTime(request.preferred_at)}</p>
                        </div>
                        <StatusBadge status={request.status} />
                    </div>
                    <p className="mt-2 text-sm text-slate-600">{request.message}</p>
                    {request.doctor_message ? <p className="mt-2 text-sm font-medium text-teal-700">Doctor: {request.doctor_message}</p> : null}
                </div>
            ))}
            {requests.length === 0 ? <EmptyText>No appointment requests yet.</EmptyText> : null}
        </div>
    );
}

function PublicStatusList({ groupedRequests }) {
    const groups = Object.entries(groupedRequests);

    if (groups.length === 0) {
        return <EmptyText>No appointment requests found.</EmptyText>;
    }

    return (
        <div className="grid gap-5">
            {groups.map(([date, requests]) => (
                <section key={date}>
                    <div className="mb-3 flex items-center gap-2 text-sm font-semibold text-slate-700">
                        <CalendarCheck size={16} className="text-teal-600" />
                        {date}
                    </div>
                    <div className="grid gap-3 md:grid-cols-2">
                        {requests.map((request) => (
                            <div className="rounded-md border border-slate-200 bg-white p-4" key={request.id}>
                                <div className="flex items-start justify-between gap-3">
                                    <div>
                                        <p className="font-semibold">{request.patient_name}</p>
                                        <p className="text-sm text-slate-500">{request.doctor.name} · {request.doctor.specialization}</p>
                                    </div>
                                    <StatusBadge status={request.status} />
                                </div>
                                <div className="mt-3 grid gap-1 text-sm text-slate-600">
                                    <p>Preferred: {formatDateTime(request.preferred_at)}</p>
                                    {request.scheduled_at ? <p className="font-medium text-teal-700">Scheduled: {formatDateTime(request.scheduled_at)}</p> : null}
                                    {request.status === 'declined' ? <p className="font-medium text-rose-700">Request declined</p> : null}
                                </div>
                                {request.doctor_message ? <p className="mt-3 rounded-md bg-slate-50 p-3 text-sm text-slate-700">Doctor: {request.doctor_message}</p> : null}
                            </div>
                        ))}
                    </div>
                </section>
            ))}
        </div>
    );
}

function PatientList({ patients }) {
    return (
        <div className="grid gap-3">
            {patients.map((patient) => (
                <div className="rounded-md border border-slate-200 bg-white p-4" key={patient.id}>
                    <div className="flex items-start justify-between gap-3">
                        <div>
                            <p className="font-semibold">{patient.full_name}</p>
                            <p className="text-sm text-slate-500">{patient.patient_no} · {patient.gender} · {patient.blood_group || 'No blood group'}</p>
                        </div>
                        <span className="rounded bg-teal-50 px-2 py-1 text-xs font-medium text-teal-700">{patient.status}</span>
                    </div>
                    <p className="mt-2 text-sm text-slate-600">{patient.phone}</p>
                </div>
            ))}
        </div>
    );
}

function Header({ title, subtitle, actions }) {
    return (
        <section className="border-b border-slate-200 bg-white">
            <div className="mx-auto flex max-w-7xl flex-col gap-5 px-5 py-6 lg:flex-row lg:items-center lg:justify-between">
                <div className="flex items-center gap-3">
                    <span className="grid h-11 w-11 place-items-center rounded-md bg-teal-600 text-white">
                        <HeartPulse size={24} />
                    </span>
                    <div>
                        <h1 className="text-2xl font-semibold tracking-normal">{title}</h1>
                        <p className="text-sm text-slate-500">{subtitle}</p>
                    </div>
                </div>
                <div className="flex flex-wrap items-center gap-2">{actions}</div>
            </div>
        </section>
    );
}

function Stat({ icon: Icon, label, value }) {
    return (
        <div className="rounded-md border border-slate-200 bg-white p-4">
            <Icon className="mb-3 text-teal-600" size={22} />
            <p className="text-2xl font-semibold">{value ?? 0}</p>
            <p className="text-sm text-slate-500">{label}</p>
        </div>
    );
}

function Panel({ title, children }) {
    return (
        <section className="rounded-md border border-slate-200 bg-white/80 p-5 shadow-sm">
            <h2 className="mb-4 text-lg font-semibold">{title}</h2>
            {children}
        </section>
    );
}

function Notice({ children }) {
    return <div className="rounded-md border border-teal-200 bg-teal-50 px-4 py-3 text-sm text-teal-900">{children}</div>;
}

function EmptyText({ children }) {
    return <p className="text-sm text-slate-500">{children}</p>;
}

function SearchBox({ value, onChange, placeholder = 'Search by name, number, phone', className = 'mb-4' }) {
    return (
        <div className={`${className} flex h-10 flex-1 items-center gap-2 rounded-md border border-slate-300 bg-white px-3`}>
            <Search size={16} className="text-slate-400" />
            <input className="w-full bg-transparent text-sm outline-none" placeholder={placeholder} value={value} onChange={(event) => onChange(event.target.value)} />
        </div>
    );
}

function StatusBadge({ status }) {
    const color = {
        pending: 'bg-amber-50 text-amber-700',
        scheduled: 'bg-teal-50 text-teal-700',
        rescheduled: 'bg-cyan-50 text-cyan-700',
        declined: 'bg-rose-50 text-rose-700',
        checked_in: 'bg-cyan-50 text-cyan-700',
        completed: 'bg-slate-100 text-slate-700',
        cancelled: 'bg-rose-50 text-rose-700',
    }[status] ?? 'bg-slate-100 text-slate-700';

    return <span className={`rounded px-2 py-1 text-xs font-medium ${color}`}>{labelize(status)}</span>;
}

function Input({ label, value, onChange, type = 'text', required = false }) {
    return (
        <label className="grid gap-1">
            <span className="text-sm font-medium text-slate-700">{label}</span>
            <input className="h-10 rounded-md border border-slate-300 bg-white px-3 text-sm outline-none focus:border-teal-600" type={type} value={value} onChange={(event) => onChange(event.target.value)} required={required} />
        </label>
    );
}

function TextArea({ label, value, onChange }) {
    return (
        <label className="grid gap-1 sm:col-span-2">
            <span className="text-sm font-medium text-slate-700">{label}</span>
            <textarea className="min-h-20 rounded-md border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-teal-600" value={value} onChange={(event) => onChange(event.target.value)} />
        </label>
    );
}

function Select({ label, value, onChange, options, required = false }) {
    const normalized = options.map((option) => (typeof option === 'string' ? { label: labelize(option), value: option } : option));

    return (
        <label className="grid gap-1">
            <span className="text-sm font-medium text-slate-700">{label}</span>
            <select className="h-10 rounded-md border border-slate-300 bg-white px-3 text-sm outline-none focus:border-teal-600" value={value} onChange={(event) => onChange(event.target.value)} required={required}>
                <option value="">Select {label.toLowerCase()}</option>
                {normalized.map((option) => (
                    <option key={option.value} value={option.value}>
                        {option.label}
                    </option>
                ))}
            </select>
        </label>
    );
}

function labelize(value = '') {
    return value.replaceAll('_', ' ').replace(/\b\w/g, (letter) => letter.toUpperCase());
}

function formatDateTime(value) {
    return new Intl.DateTimeFormat('en-IN', {
        dateStyle: 'medium',
        timeStyle: 'short',
    }).format(new Date(value));
}

function formatDate(value) {
    return new Intl.DateTimeFormat('en-IN', {
        dateStyle: 'full',
    }).format(new Date(value));
}

function toLocalDateTime(value) {
    if (!value) {
        return '';
    }

    const date = new Date(value);
    date.setMinutes(date.getMinutes() - date.getTimezoneOffset());

    return date.toISOString().slice(0, 16);
}

createRoot(document.getElementById('app')).render(
    <StrictMode>
        <App />
    </StrictMode>,
);
