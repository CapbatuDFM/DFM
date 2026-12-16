# Teks proposal (hasil ekstrak otomatis dari proposal.pdf)

> Ekstrak teks mentah dari PDF. Tabel bisa berantakan; lihat proposal.pdf untuk tata letak asli. Catatan: proposal ini ditulis sebelum dosen meminta peran Penyewa. Batasan lama di III.2 (pembayaran di luar scope, penghuni tidak punya akses) SUDAH DIGANTI oleh keputusan di CLAUDE.md.

```text
    PROPOSAL CAPSTONE DESIGN & PROJECT




Development of a Boarding House Management Information
 System for Tenant, Payment, and Inventory Management




                         By:


      102022340306      Gusti Muhammad Malvin
                        Athallahsyah


      102022340338      Fata Aghna Putiaratqa


      102022340217      Ahmad Dwi Juliyansyah
   BACHELOR PROGRAM OF INFORMATION SYSTEMS

           FACULTY OF INDUSTRIAL ENGINEERING

                            TELKOM UNIVERSITY

                                  2026

                            TABLE OF CONTENTS

TABLE OF CONTENTS​                              2

LIST OF FIGURES​                                3

LIST OF TABLES​                                 4

LIST OF SYMBOLS (IF ANY)​                       5

LIST OF APPENDICES​                             6

BAB I INTRODUCTION​                             7

   I.1 Background​                              7

   I.2 Root Cause Analysis​                     8

   I.3 Problem Formulation​                     8

   I.4 Proposed Solution​                       9

   I.5 Development Objectives​                  11

   I.6 Development Benefits​                    11
BAB II LITERATURE REVIEW​                                                  13

  II.1 Body of Knowledge​                                                  13

  II.1.2 Data​                                                             13

  II.2 Theory / General Concepts / Models / Related Standard Frameworks​   14

  II.3 Comparison of Development Methods​                                  15

BAB III SPECIFICATIONS AND DEVELOPMENT MECHANISMS​                         20

  III.1 Regulations and Scientific Standards of Information Systems​       20

  III.2 Development Constraints​                                           21

  III.3 Development Mechanism​                                             23

      III.3.1 Systematics of Development​                                  23

      III.3.2 Data Collection Mechanism​                                   27

      III.3.3 Validation and Evaluation Mechanism​                         30

      III.3.4 Development Timeline​                                        33

APPENDIX​                                                                  34
                               LIST OF FIGURES

Figure 1.1 Fishbone Diagram​                        8

Figure 2.1 Information Systems Body of Knowledge​   13

Figure 3.1 Gantt Chart​                             33
                               LIST OF TABLES

Table 2.1 Comparison of SDLC Models​                                   17

Table 3.1 Regulations and Standards Applied in the Project​            20

Table 3.2 Development Constraints, Design Decisions, and Trade-offs​   22

Table 3.3 Development Constraints, Design Decisions, and Trade-off​    23

Table 3.4 Development Constraints, Design Decisions, and Trade-off​    26

Table 3.5 Stakeholder Feedback​                                        28
LIST OF SYMBOLS (IF ANY)
                     LIST OF APPENDICES

A. EVIDENCE OF COMMUNICATION WITH PROBLEM OWNER​        34

B. DOCUMENTATION OF COMMUNICATION WITH PROBLEM OWNER​   35

C. DATA COLLECTION INSTRUMENTS​                         35

D. ADVISORY LOGBOOK​                                    35

E. AI USE DECLARATION​                                  36

F. MEMBER TASK DISTRIBUTION AND CONTRIBUTION​           37
                         BAB I​         INTRODUCTION

I.1​ Background

Managing a boarding house involves various operational activities, including managing
resident data, monitoring room occupancy, maintaining operational supplies, and handling
rental payments. Studies on boarding house management indicate that manual
administrative processes can lead to inefficiencies in managing resident information and
transactions. At Kos Jannati, for example, manual data processing and rent payment
management resulted in inconsistencies between entered data and generated records
(Alvivi & Voutama, 2024).

Renatha Living is a 12-room boarding house located in Baturaden, Bandung, which has
been operating for two years. According to the owner, Mr. M. Adhi Deta Septianto, its
daily operations are still largely managed through separate manual processes. Operational
supplies are initially recorded in a physical notebook before being transferred to
Microsoft Excel, requiring additional time to update inventory records. This process also
creates the risk of delays and discrepancies between recorded inventory and actual stock
conditions, making it difficult to determine the appropriate timing and quantity for
restocking.

Furthermore, resident information, including former residents, current residents, and
prospective residents who have paid a down payment (DP) and are waiting for an
available room, is not managed within a centralized system. As a result, the owner faces
difficulties monitoring room occupancy and determining the queue order when rooms
become available. These limitations may delay the communication of room availability
and reduce the efficiency of resident turnover. In addition, operational information,
including inventory, resident records, room occupancy, waiting lists, and rental payments,
is maintained across separate records and platforms. Consequently, the owner must check
multiple information sources and visit the property directly to monitor its overall
operational condition.

This situation involves two main stakeholders with different operational needs. First, the
owner requires consolidated and accessible information to monitor inventory, occupancy,
waiting lists, and payments, enabling more informed decisions without always being
physically present at the property. Second, the caretaker, who handles daily operations,
needs a more efficient way to record and update information while minimizing repetitive
administrative work. The proposed system is therefore designed to support both
stakeholders by simplifying operational management and providing centralized access to
relevant information.

Addressing these challenges requires the application of multiple areas of the Information
Systems Body of Knowledge. Enterprise Information Systems Development (EISD) is
needed to analyze stakeholder requirements and design an integrated web-based system
that supports inventory management, resident administration, room occupancy, waiting
list management, and rental payment recording through a centralized dashboard.
Enterprise Data Management (EDM) is required to establish a structured data model,
maintain data consistency, and ensure that operational information is stored and managed
reliably. Potential solutions range from developing a custom web-based application to
adopting existing property management platforms. The appropriate approach depends on
operational requirements, budget constraints, and the technical capabilities of the property
management team. Therefore, this Capstone Design Project aims to design an integrated
boarding house management information system that centralizes operational data and
provides a dashboard to support more efficient monitoring and decision-making.

I.2​ Root Cause Analysis

A root cause analysis was carried out using a Fishbone diagram to establish the root
causes of poor inventory and resident management at Renatha Living. The causes have
been grouped into the following categories: Man, Method, Machine, Material,
Measurement and Environment. The causes identified fall into a number of areas
including the reliance on manual data entry, the reliance on memory, no standardised
recording procedure, the use of disparate Excel files, no link between the inventory and
resident records, no clear definition of resident status, difficulty in establishing the order
of the waiting list and no minimum stock alerts. All of these factors have a bearing on
how the owner and caretaker manage the operational supplies, manage room occupancy
and manage the prospective residents on the waiting list. The Fishbone diagram below
shows the root causes and forms the basis for the areas that the proposed solution will
address.
                                   Figure 1.1 Fishbone Diagram

I.3​ Problem Formulation

This study addresses the issues and root causes described in the previous section and
focuses on the following research questions:

    1.​ How can an information system support the direct recording of operational
        supply inventory without requiring initial manual recording in a notebook and
        subsequent transfer to Microsoft Excel, enabling faster data updates?

    2.​ How can an information system maintain consistency between recorded
        inventory and actual stock conditions, allowing the management to determine the
        appropriate timing and quantity for restocking?

    3.​ How can an information system centrally manage data on former residents,
        current residents, and prospective residents on the waiting list, enabling the
        management to monitor room occupancy status and determine the queue order
        when rooms become available?

    4.​ How can an information system improve the communication of room availability
        and make the resident turnover process more efficient?
    5.​ How can an information system integrate boarding house operational
        information, including inventory, resident records, room status, waiting lists, and
        rental payments, into a single platform, eliminating the need for the owner to
        check multiple separate information sources?

    6.​ How can an information system enable the owner to remotely monitor
        operational conditions and make informed decisions without having to visit the
        property in person?

I.4​ Proposed Solution

I.4.1 Alternative Solution Analysis

        The team considered three alternatives. All are viewed through the two BoK
areas of this project, Data (EDM) and Development (EISD). Each is described by its BoK
perspective, application scheme, strengths, and weaknesses.

    ●​ Alternative 1: Centralized Web-Based Information System

        A system that manages inventory, resident, room occupancy, waiting list, and
        rental payment data within a single centralized database. It connects all records,
        monitors stock levels, and organizes the waiting list based on resident status and
        room availability. However, it requires the most development effort.

            ○​ Strengths: Eliminates separate manual records, improves data
                consistency, organizes the waiting list, and provides automatic
                notifications when stock reaches the minimum threshold.

            ○​ Weaknesses: The caretaker must adapt to a new system and consistently
                enter operational data. Hosting and system maintenance are also required.

    ●​ Alternative 2: Integrated Spreadsheet (Google Sheets)

        A single workbook with linked sheets, formulas, and conditional formatting to
        monitor stock levels, resident information, room occupancy, and waiting lists,
        supported by an SOP for data updates. It improves data organization but does not
        fully automate the operational process.
            ○​ Strengths: Low cost, quick to implement, and familiar to the caretaker.
                The SOP helps establish a more consistent recording process.

            ○​ Weaknesses: Data entry remains manual and prone to errors. Stock alerts
                depend on someone checking the workbook, and the spreadsheet has
                limited enforcement of data relationships and status rules.

    ●​ Alternative 3: Descriptive Analytics Dashboard

        A dashboard that collects and displays existing operational information, including
        stock levels, resident records, room occupancy, waiting lists, and rental payments.
        It helps the owner understand the current operational situation but does not
        fundamentally change the data recording process.

            ○​ Strengths: Improves operational visibility, requires relatively little
                development effort, and utilizes existing operational data

            ○​ Weaknesses: Only describes the current situation. Data recording
                remains manual, waiting list management is not automated, and the
                dashboard depends on staff consistently updating the information.

I.4.2 Selected Solution

        Therefore, our team selects Alternative 1, a centralized web-based information
system with integrated operational modules and automatic stock notifications.

We select Alternative 1 based on the following three considerations:

    1.​ It addresses the root causes. This alternative reduces reliance on manual
        recording across separate files, centralizes operational data, and provides
        automatic stock notifications. These capabilities address the identified issues
        related to Man, Method, Material, and Measurement.

    2.​ It aligns with the problem formulation. Inventory, resident records, room
        occupancy, waiting lists, and rental payments are managed through integrated
        modules that share a centralized database, addressing all six research questions.

    3.​ The caretaker remains in control. The system supports inventory monitoring
        and waiting list management, while the caretaker remains responsible for
        updating operational information and coordinating with prospective residents
        regarding room availability and move-in arrangements.

Our team rejects the other alternatives as the primary solution for the following reasons.
Alternative 2 improves data organization at a relatively low cost, but data entry remains
manual, leaving the risk of forgotten updates and input errors. Alternative 3 improves
operational visibility but does not fundamentally change how information is recorded and
managed. Therefore, a dashboard can instead be incorporated as part of Alternative 1,
where all operational data is centralized.

I.5​ Development Objectives

The development objectives are established to address the identified problems and
achieve the following outcomes:

    1.​ To transform the operational supply inventory recording process, which
        previously relied on sequential manual recording in a notebook and Microsoft
        Excel, into an integrated and centralized web-based inventory recording system.

    2.​ To transform inventory monitoring, which was previously conducted manually,
        into a structured stock monitoring process equipped with minimum stock
        thresholds and automatic notifications when inventory reaches the minimum
        threshold.

    3.​ To transform the management of resident and prospective resident data, which
        was previously unstructured, into a centralized system that distinguishes between
        active residents, new residents, and prospective residents waiting for an available
        room.

    4.​ To transform the monitoring of room occupancy and waiting lists, which was
        previously managed through separate records, into an integrated monitoring
        process that makes room availability and queue order easier to identify.

    5.​ To transform the management of inventory, resident, room status, waiting list,
        and rental payment information, which was previously scattered across different
        records, into a single integrated web-based information system.
    6.​ To transform the operational monitoring process, which previously required the
        boarding house owner to visit the property in person, into a web-based
        monitoring system that can be accessed remotely.

I.6​ Development Benefits

        The benefits of the proposed system are described for each main stakeholder
based on the identified operational problems.

For the Problem Owner / Business Owner

    ●​ Provides centralized and accurate information on inventory, resident records,
        room occupancy, waiting lists, and rental payments.

    ●​ Reduces the risk of undetected stock shortages through minimum stock
        thresholds and automatic notifications.

    ●​ Simplifies operational monitoring by eliminating the need to check multiple
        separate records.

    ●​ Enables remote access to operational information without requiring the owner to
        visit the property.

    ●​ Supports more informed decision-making through accessible and up-to-date
        operational data.

    ●​ Improves operational efficiency and helps the owner manage the boarding house
        more effectively.

For the Caretaker

    ●​ Simplifies inventory recording and updating through an integrated web-based
        system.

    ●​ Reduces repetitive administrative work and the risk of data entry errors.

    ●​ Makes it easier to monitor room occupancy and manage prospective residents
        waiting for available rooms.
●​ Provides more structured operational records and reduces dependence on separate
    Excel files.

●​ Simplifies the process of updating resident information, room status, waiting lists,
    and rental payment records.
                    BAB II​            LITERATURE REVIEW

II.1​ Body of Knowledge




                    Figure 2.1 Information Systems Body of Knowledge​



II.1.1​ Development

        The Development area covers the analysis, design and building of information
systems. For Renatha Living, systems analysis and design turns the needs of the owner,
the caretaker and the residents into requirements, and application development builds
them into a web-based system with inventory, resident, and queue modules and a
dashboard.    The    team    applies    this   area   in   requirement   analysis,   system
design,implementation and testing, and evaluates the result on whether it reduces
repetitive data entry and keeps records consistent.
II.1.2​ Data

        The data body of knowledge is relevant to this project because the problem
comes from how data is recorded and linked. Stock, resident, and queue recorded on
separate Excel sheets, so they are not connected, can be duplicated, and leave resident
status unclear. This body of knowledge to build one data model in which each resident
record is linked to its status, queue position, will be applied through Data Management.
Data quality rules, such as required fields, no duplicate residents, valid status values, and
minimum stock thresholds, will keep the data consistent. Data Visualization will then
present current stock, occupancy, and queue in a clear summary view for the owner and
caretaker.

II.2​ Theory / General Concepts / Models / Related Standard Frameworks

II.2.1​ System modeling and information display

The Unified Modeling Language (UML) provides standard diagrams for describing a
system (Object Management Group, 2017). Use case diagrams can record what the
owner, the caretaker and residents each need from the system. Activity diagrams can
describe the queue and reminder flows, and class diagrams can describe the data
structure. The same notation was used in the Kos Jannati and Kos Lili.

Few (2006) gives design principles for dashboards. A dashboard should show high-level
summaries and flag exceptions, fit on one screen, and avoid decoration that carries no
information. For Renatha Living, this means the dashboard shows items such as low
stock, vacant rooms, and queue length, and leaves detailed records to the module pages.​



II.2.2​ Model-View-Controller (MVC) Architecture

Model-View-Controller (MVC) is a software design pattern that splits an application into
three connected components. The Model handles data and business logic, the View
handles presentation, and the Controller passes user input and updates between the Model
and the View (Reenskaug, 1979). Dividing responsibilities this way makes software more
modular, easier to maintain, and easier to scale. This project uses Laravel, a PHP
framework built around the MVC pattern. Eloquent models manage the data and business
logic, Blade templates render the views, and controllers handle incoming requests and
connect the two. With concerns kept separate, future development and maintenance can
be handled more efficiently.

II.2.3​ Laravel Framework

Laravel is an open-source PHP framework, released in 2011, that follows the MVC
pattern and provides ready-made components such as routing, authentication, validation,
database access, and task scheduling (Laravel, n.d.). Its Eloquent ORM, based on the
Active Record pattern (Fowler, 2003), while migrations keep the database schema
consistent and version-controlled. Laravel’s features also match the problems at Renatha
Living: validation reduces input errors, authorization separates owner and caretaker
access, the task scheduler and notification system automate reminders for low stock, and
vacant rooms, and built-in protections against CSRF, SQL injection, and XSS help secure
residents’ personal data.

II.2.4​ Relational Data Model and Normalization

A relational database stores data in related tables, and normalization is the formal basis
for its logical design, aimed at minimizing data redundancy and the data anomalies it
causes (Taipalus, 2025). Entity-relationship modeling is used first to identify the entities,
their attributes, and the relationships between them before any table is created. For
Renatha Living, the entities are resident, room, queue entry, stock item, and stock
movement. A room holds one active resident (to be confirmed with the owner), and each
queue entry belongs to one prospective resident. Each fact is stored once and linked by
keys, so a change of resident status is made in one place and appears in the room, and
queue. This addresses the Material factor in the root cause analysis, where the same data
was spread across separate Excel sheets.

II.3​ Comparison of Development Methods

A Software Development Life Cycle (SDLC) model provides a structured approach for
organizing the activities involved in software development. Different SDLC models
organize activities such as requirements analysis, design, implementation, testing, and
evaluation in different ways. Therefore, the selection of an appropriate development
model should consider the characteristics and needs of the system being developed.
For this project, three SDLC models are compared: Waterfall, Prototyping, and Iterative
and Incremental Development. These models are compared based on their development
flow, requirement handling, delivery approach, stakeholder involvement, testing, and
ability to accommodate changes. The comparison is used to determine the development
model that is most suitable for the development of the boarding house management
information system.

II.3.1 Waterfall Model

The Waterfall Model organizes software development activities into sequential phases,
typically requirements analysis, system design, implementation, testing, and deployment.
Wahyudi et al. (2023), for example, followed this flow to build a web-based boarding
house information system, from needs analysis through system design, implementation,
and testing. The model follows a plan-driven approach in which activities are planned in
advance.

The Waterfall Model is suitable when system requirements can be identified and remain
relatively stable throughout development. Its sequential structure provides clearly defined
development stages. However, because the stages are separated, changes identified during
later stages may require developers to revisit activities that have already been completed.
This makes the model less suitable when requirements, such as queue rules or reminder
timing, need to be refined once the caretaker starts using the system.

II.3.2 Prototyping Model

The Prototyping Model involves developing an initial version of a system that can be
used to demonstrate concepts, explore design alternatives, and obtain further information
about the problem and possible solutions. The prototype allows the owner and caretaker
to evaluate an early representation of the system and provide feedback that can be used to
refine requirements and design.

Prototyping is particularly useful when requirements are not completely understood at the
beginning of development or when user feedback is needed to clarify expected behavior.
However, its primary role is to support requirement clarification and design exploration.
Although prototyping can support interface design and early requirement validation in
this project, it does not fully represent the intended development process in which
functional modules are gradually implemented, integrated, tested, and improved until the
complete system is produced.




II.3.3 Iterative and Incremental Development

Iterative and Incremental Development develops a system through repeated development
cycles while gradually adding functionality. In this process, the system evolves through
multiple iterations, with each iteration providing an opportunity to refine previous work
and add further functionality.

The iterative aspect allows requirements, designs, and implementations to be reviewed
and refined based on the results of previous iterations. At the same time, the incremental
aspect allows the system to be divided into smaller functional components that are
progressively integrated into the complete system. Each iteration can involve
requirements analysis, design, implementation, testing, and integration, and produces a
working subset of the system. This enables feedback and findings from one iteration to be
incorporated into subsequent iterations.

II.3.4 Comparison of SDLC Models

The three SDLC models have different characteristics that influence their suitability for
the proposed system. Table 1 compares the models based on characteristics relevant to the
development of the boarding house management information system.

                        Table 2.1 Comparison of SDLC Models



    Characteristic               Waterfall        Prototyping           Iterative and
                                                                        Incremental



 Development flow       Development           Development           Development
                        progresses through    focuses on creating   occurs through
                        sequential phases     and refining          repeated iterations
                                                                    and functional
                                             prototypes             increments



Requirement           Requirements are       Requirements are       Initial requirements
handling              primarily defined at   clarified through      can be refined
                      the beginning          prototype feedback     during subsequent
                                                                    iterations



Functional delivery   Working system is      Early prototype        Working
                      primarily produced     represents expected    functionality is
                      after the main         system behavior        gradually added
                      development                                   through increments
                      phases



Stakeholder           Mainly occurs at       Frequent during        Can be obtained
feedback              defined                prototype              after each iteration
                      development stages     evaluation             or increment



Handling changes      Changes in later       Changes are            Changes can be
                      stages may require     expected during        incorporated into
                      revisiting             prototype              subsequent
                      completed phases       refinement             iterations



Testing approach      Testing mainly         Prototype is           Testing can be
                      follows the            evaluated              performed within
                      implementation         repeatedly to refine   each iteration
                      phase                  requirements and
                                             design
 System refinement      Limited once a         Focuses on refining    Existing
                        phase has been         the prototype based    functionality can be
                        completed              on feedback            refined while new
                                                                      functionality is
                                                                      added



 Development            Complete system        Prototype followed     Progressively
 output                 after sequential       by the development     evolving working
                        development stages     of the final system    system



 Suitability for the    Less flexible when     Useful for             Allows the stock,
 boarding house         queue rules and        validating             resident and queue,
 system                 reminders need         requirements and       modules to be
                        refinement             interfaces             implemented,
                                                                      tested, and refined




II.3.5 Selected Development Method

Based on the comparison, Iterative and Incremental Development is selected as the
development method for this project. The proposed system consists of several related
functional components, including the stock module with alerts, the resident and queue
module, and the integrated summary view. These components can be developed gradually
as functional increments while maintaining integration with previously developed
components.

The iterative characteristic is also suitable for the project because some system behaviors,
particularly the queue ordering rules and the timing of reminders and alerts, may require
refinement after implementation and testing with the caretaker. Results from an iteration
can be used to improve requirements, the data model, and functionality in subsequent
iterations. This enables the development team to evaluate individual modules
progressively rather than waiting until all components have been completed.

The Waterfall Model is not selected because its sequential structure provides less
flexibility for a system in which rules and data requirements may need to be refined based
on development results and feedback from the problem owner. Although Waterfall
provides clearly structured stages, returning to previously completed stages may become
necessary when changes are identified during implementation and testing.

The Prototyping Model is not selected as the main development method because its
primary purpose is to clarify and refine requirements through prototypes. Prototyping
may still be useful during interface design or early requirement validation. However, this
project requires multiple functional modules to be implemented, integrated, tested, and
progressively improved. Iterative and Incremental Development therefore provides a
more appropriate overall development structure for the proposed system.
       BAB III​        SPECIFICATIONS AND DEVELOPMENT
                                     MECHANISMS



III.1​ Regulations and Scientific Standards of Information Systems

This project follows international standards for software engineering and software quality,
a national regulation on personal data, and scientific references on data quality

              Table 3.1 Regulations and Standards Applied in the Project



    Standard or                   Focus                    Application in this project
      regulation



ISO/IEC/IEEE            A common framework of         The work is organized into
12207:2026,             processes, activities, and    requirements definition, design,
Software life cycle     tasks for the software life   implementation, integration,
processes               cycle. It does not require a verification, and validation, applied
                        specific life cycle model     one module at a time. This is
                        and can be applied            consistent with the Iterative and
                        iteratively and               Incremental method selected in
                        incrementally.                Chapter II.



ISO/IEC                 Quality characteristics of    Functional suitability, usability,
25010:2023, Product software products.                reliability, and security are used as
quality model                                         acceptance criteria and as the basis
                                                      of the evaluation questionnaire.



Law No. 27 of 2022 Protection of personal             Residents' names are personal data.
on Personal Data        data in Indonesia.            The system collects only the fields it
                                                      needs, restricts access by role,
Protection (UU                                        records consent, and personal data is
PDP)                                                  masked in the report appendices.



Data quality           Accuracy, completeness,        These dimensions guide the
dimensions             timeliness, and                validation rules in the system and the
(Ghalavand et al.,     consistency as common          data quality checks during testing.
2024)                  dimensions of data
                       quality.




III.2​ Development Constraints

The development constraints are described in two parts: the scope and limits of the
research object and the output, and the types of constraints that shape the design
decisions.

Scope and limits of the development

    ●​ Research object. The project is a case study of one boarding house, Renatha
        Living with 12 rooms, and its owner and caretaker. Other boarding houses and
        wider adoption are outside the scope.

    ●​ Product output. The output is a working web-based system with five modules,
        tested with the problem owner. It does not extend to production-grade security,
        large-scale optimization, or accounting and rent payment handling, which are not
        part of the five modules in the objectives.

    ●​ Data and integration. The system uses copies of the owner's existing Excel
        records, imported after cleaning. It is not integrated with external systems,
        messaging platforms, or devices, and personal data is masked in the report.

    ●​ Technology and infrastructure. The system runs as a web application on low-cost
        hosting, with tools chosen to fit the budget and the team's skills. Cloud-native or
        distributed deployment is excluded.
    ●​ Feature development. Queue order follows the date a prospective resident joined
        the queue. Reminders and alerts appear in the system and can be sent by email.
        Automatic messages to residents' phones, forecasting of stock use, and native
        mobile applications are excluded.

    ●​ Users. The owner and caretaker are the system users and log in with different
        roles. Residents and prospective residents are informed by the caretaker and have
        no self-service access in this version.

Five types of constraints also shape the design of the system. Table 3.2 shows how each
constraint changes a design decision and what trade-off the decision creates.




        Table 3.2 Development Constraints, Design Decisions, and Trade-offs



      Type               Constraint          Effect on the design         Trade-off
                                                  decision



Economic           Renatha Living is a Use open-source tools Low running cost,
                   small        boarding and low-cost or free-tier but no automatic
                   house with 12 rooms hosting. Do not use paid messages                to
                   and     a     limited messaging       gateways; residents'      phones
                   technology budget. reminders appear in the and limited hosting
                   The student team system and can be sent capacity.
                   has     no    project by email.
                   funding.



Legal              Names, personal         Collect only the fields Extra login steps
                   data under UU PDP. needed, use role-based and            some      data
                                           login, record consent, hidden              from
                                                                     unauthorized users,
                                           and mask personal data which adds design
                                           in the report appendices.           work.



Social-cultural   The     caretaker     is Use     short        data-entry Easier adoption, but
                  used to Excel and is forms,          screen         layouts fewer         advanced
                  not trained in IT.       close to the current Excel screens               and   less
                                           columns,             and       an flexibility.
                                           interface             language
                                           confirmed            in       the
                                           interviews.                Import
                                           existing Excel data.



Production        Three students have Limit the scope to five Payments, a native
capability        about     ten   weeks modules             and          one mobile     app,      and
                  (weeks 5 to 14) and summary view. Build the messaging
                  limited development highest-value                  module integration are left
                  experience.              first, in iterations.               for future work.



Environment       Records              are Keep all records in one Hosting uses energy
and               scattered       across system            to          avoid and needs ongoing
sustainability    separate files, and duplicate files. Choose a maintenance,                      and
                  the system should simple,                documented documentation adds
                  remain usable after stack that others can effort.
                  the project ends.        maintain, and set up
                                           backups.
III.3​ Development Mechanism

III.3.1​Systematics of Development

The team follows Iterative and Incremental Development, the method selected in Section
II.3.5. The system is built one module at a time, and each iteration produces a working
increment that the owner and the caretaker review before the next one begins. The work
inside an iteration follows the process groups of ISO/IEC/IEEE 12207 listed in Section
III.1: requirements definition, design, implementation, integration, verification and
validation. Figure 3.1 shows the sequence.
1. Start​
The development begins after the problem owner, Renatha Living, has agreed to take part
and the team has agreed on the scope with the course advisor.

2. Problem Identification and Requirements​
The team defines what the system must do. It uses the mechanisms in Section III.3.2:
semi-structured interviews with the owner and the caretaker, a questionnaire for residents
and prospective residents, observation of daily routines, and a review of existing records
(stock notes, and resident). The output of this stage includes:

    ●​ a list of functional and non-functional requirements for the five modules (stock,
        resident and queue, and dashboard);

    ●​ initial UML models, namely a use case diagram for the owner and the caretaker;

    ●​ a data quality baseline and the manual time baseline, which are used later in the
        final evaluation.

3. Planning of Increments​
The requirements are divided into increments, and each increment is one functional
module that delivers working functionality. The team ranks the increments by value to the
owner and by dependency on other modules. The stock module with minimum-stock
alerts is a likely first increment because it addresses the first research question directly.
The resident and queue module. The integrated summary view comes last, once the data
is centralized. The owner confirms the order. The plan also sets the scope and the target of
each increment within the available weeks (weeks 5 to 14), in line with the production
constraint in Table 3.2.

4. Build the Increment​
The team builds one increment at a time through a compact cycle of design and
implementation.

    ●​ Design: The team drafts or updates the entity-relationship model and the UML
        activity and class diagrams for the module, and designs the screens to closely
        match the caretaker’s current Excel columns.
    ●​ Implementation: the module is coded with Laravel using the MVC pattern.
         Eloquent models handle data and business logic, Blade templates render the
         views, and validation rules enforce data quality (required fields, no duplicate
         residents, valid status values).

    ●​ Data: The team imports cleaned copies of the owner’s Excel records as test data,
         and masks personal data in line with Law No. 27 of 2022 (UU PDP).

5. Increment Testing​
The team tests each finished increment before the owner and the caretaker review it. The
team prepares black-box test cases from the module’s requirements and records input,
expected result, actual result, and pass or fail (Pressman & Maxim, 2020). Examples are
an alert when stock falls below its threshold, a queue order that follows the date a
prospective resident joined. Failed cases are corrected and retested before the review.

6. Review and Feedback​
The team demonstrates the increment to the owner and the caretaker in a sprint review
and walks them through the related UML models. The owner confirms that the module
and the dashboard show what is needed to decide. The caretaker confirms that the screens
and the queue and reminder flows match daily work. All comments go into the feedback
log with the date, the person, the comment, and the change made (Hayati & Maryam,
2025).

7. Changes Needed? (Decision)​
The team checks the feedback log.

    ●​ Yes: the requirements, the data model, or the module behaviour need refinement
         (for example, queue ordering rules or reminder timing). The flow returns to Build
         the increment, and the change is implemented and tested again.

    ●​ No: the increment is accepted and moves to integration.

8. Integration​
The accepted increment is merged into the system built so far. The team checks that it
shares the same database and does not break earlier modules, for example that a change of
resident status appears consistently in the room, and queue. Integration tests are run on
the combined system.
9. More Increments? (Decision)

    ●​ Yes: the next planned increment is taken, and the flow returns to Build the
         increment.

    ●​ No: all five modules are integrated, and the system moves to the final stage.

10. Demonstration and Evaluation​
The complete system is demonstrated to the owner and the caretaker and evaluated
against the manual baseline from Section III.3.2. As described in Section III.3.3, the
evaluation consists of final black-box testing, the System Usability Scale (SUS), the
acceptance items (perceived usefulness and ease of use), a before-and-after comparison of
data consistency and operational efficiency, and the repeated resident questionnaire.

11. End​
The development ends when the evaluation results are recorded and the system and its
documentation are handed over to the problem owner.

III.3.2​Data Collection Mechanism

The team gathers information from four different sources: interviews with the owner and
caretaker, a brief questionnaire for current and potential residents, observations of daily
activities, and the records and application data that Renatha Living has on file. Table 3.1
provides a summary of these sources.

           Table 3.3 Development Constraints, Design Decisions, and Trade-off


  Data source         Data collected     Mechanism      Respondent or         Used for
                                                            source


 Owner                Decision         Semi-structured Boarding           Requirements
                      needs, budget    interview        house owner       (problem 1),
                      limits,                                             dashboard
                      operational                                         design
                      problems,                                           (problem 2)
                      expectations
                for the
                dashboard


Caretaker       Daily routines    Semi-structured Caretaker         Requirements,
                for stock,        interview                         interface design
                resident
                records, and
                queue pain
                points; comfort
                with new tools


Residents and   Needs around      Short           All current       Requirements,
prospective     queue status      questionnaire   residents and     evaluation
residents       and stocks                        all prospective   baseline
                availability                      residents in the (problem 3)
                                                  queue


Daily           How stock is      Direct          Caretaker at      Process models,
operations      counted, how      observation     work              baseline time
                parking is                                          measures
                recorded, how
                queue entries
                and move-ins
                are handled


Existing        Stock notes,      Copies and      Owner and         Data model,
records and     resident          exports         caretaker         data quality
applications    records                                             baseline, test
                (prospective,                                       data
                current,
                former), data
                from the
                   separate IoT
                   applications




Interviews

The owner and the caretaker are interviewed in person at Renatha Living, one at a time,
using a semi-structured guide prepared beforehand. The guide makes sure the same core
topics are covered with both people and leaves room for follow-up questions (Kallio et
al., 2016). Each interview is planned for 45 to 60 minutes. The guide covers how stock,
resident records, and the queue are handled today, where the work breaks down, what
information each person needs in order to decide or act, which IoT applications are in use,
and what the caretaker is comfortable operating. With consent, the team records the
audio, writes a transcript, and sends a summary back to the interviewee to correct any
misunderstanding. The guide and the transcripts go in Appendix C.

The owner is the problem owner and decides on inventory, occupancy and resident
engagement, so the owner can state the requirements, the budget limits and what the
dashboard must show. The caretaker does the daily recording and will use the system
most, so the caretaker can describe the real workflow and what would make a new tool
hard to adopt. Chapter I named caretaker competence as a factor in choosing the solution.

Questionnaire for residents and prospective residents

Residents and prospective residents are asked by questionnaire because they are more
numerous than the owner and the caretaker and meet the process at only a few points:
waiting in the queue. The questionnaire has about ten short items on a five-point Likert
scale (Likert, 1932) and two open questions, written in Indonesian. It asks how clear
queue status is, how residents hear about updates and how the stock availability in the
residents. The items follow the stakeholder concerns in Chapter I and the fact-finding
guidance in Kendall and Kendall (2019). The owner and the caretaker review the draft for
wording and relevance, and two residents answer it first to check that the items are clear.
A respondent must be a current resident or a prospective resident who has an entry in the
down payment queue. Renatha Living has only 12 rooms, so the team asks everyone who
meets this criterion instead of drawing a sample.

Observation

The team observes two routines: counting and recording stock, and handling a queue
entry or a move-in. Observation takes place at Renatha Living in two or three sessions of
about two hours each, held at different times of day so that morning and evening routines
are both seen. The observer notes the steps taken, the tools used, the time each step takes,
and every point where data is rewritten or looked up twice. The timings become the
baseline for the efficiency comparison in Section III.3.3, and the steps feed the process
models.

Existing records and application data

The owner and the caretaker provide the handwritten stock notes, the records of
prospective, and current and former residents. The team photographs or copies them with
permission and enters the handwritten items into a spreadsheet so that all sources can be
profiled in the same way. The team counts the records at intake and checks them for
missing fields, duplicates and conflicts between sources, using the data quality
dimensions of Wang and Strong (1996). The results give a data quality baseline, a starting
point for the data model, and test data for the new system.

Resident records are personal data. The team collects only the fields the system needs,
keeps the files private to the team, and anonymizes them in the report, in line with Law
No. 27 of 2022 on Personal Data Protection.

III.3.3​Validation and Evaluation Mechanism

During development, validation occurs when stakeholders review the results of each
sprint. Evaluation takes place at the conclusion, when the system is assessed against the
manual baseline outlined in Section III.3.2. The instruments are listed in Table 3.2.
         Table 3.4 Development Constraints, Design Decisions, and Trade-off


Instrument         Purpose            Reference        Who answers      When


Feedback log       Validate           Hayati &         Owner,           Every sprint
                   requirements,      Maryam           caretaker        review
                   models and         (2025)
                   prototypes


Black-box test     Check each         Pressman &       Team, with the   After each
cases              function against   Maxim (2020)     caretaker        module and
                   its requirement                     observing        before the
                                                                        final
                                                                        evaluation


System             Rate ease of use   Brooke (1996); Owner,             After the final
Usability Scale                       Sharfina &       caretaker        sprint
(SUS)                                 Santoso (2016)
                                      for the
                                      Indonesian
                                      version


Acceptance         Check whether      Davis (1989)     Owner,           Same session
items              the owner and                       caretaker        as SUS
(perceived         the caretaker
usefulness and     would adopt the
ease of use)       system


Before and after   Compare the        Wang &           Measured by      Baseline
indicators         system with        Strong (1996);   the team         during data
                   manual             DeLone &                          collection,
                   procedures
                                       McLean                               repeated after
                                       (2003)                               the final sprint


 Resident           Measure            Likert (1932)     Residents,         Repeated after
 questionnaire      satisfaction of                      prospective        the final sprint
 (repeated items)   residents and                        residents
                    prospective
                    residents


Validation during development

At the end of each sprint, the team demonstrates the module or prototype to the owner
and the caretaker and walks them through the related UML models. Their feedback goes
into a log with the date, the person, the comment and the change made. Hayati and
Maryam (2025) kept a log like this for KosMu and used it to show what changed between
prototypes. The owner confirms that the requirements and the dashboard show what is
needed to decide. The caretaker confirms that the screens and the queue and reminder
flows match daily work. This is the sprint review chosen in Section II.3.

Evaluation at the end

Each module gets black-box test cases built from its requirements, recorded as input,
expected result, actual result and pass or fail (Pressman & Maxim, 2020). Examples are
an alert when stock falls below its threshold, and a queue order that follows the stated
rule.

Usability is measured with the System Usability Scale, a ten-item questionnaire that gives
a score from 0 to 100 (Brooke, 1996). The team uses the Indonesian adaptation (Sharfina
& Santoso, 2016), and scores above about 68 are usually read as above average (Sauro &
Lewis, 2016). The acceptance items ask about perceived usefulness and ease of use, the
two beliefs that Davis (1989) links to adoption. The owner and the caretaker are the only
direct users, so the team reports their scores one by one and does not average them.

The comparison with manual procedures follows the third research problem in Chapter I.
Data consistency is the share of stock items whose counted quantity matches the recorded
quantity, plus the number of conflicts between resident, and queue judged with the data
quality dimensions of Wang and Strong (1996). Operational efficiency is the time needed
to update stock and to compile the monthly summary, observed in the same way as the
baseline. Stakeholder satisfaction comes from SUS, the acceptance items and the repeated
items of the resident questionnaire. In the model of DeLone and McLean (2003), the
black-box tests cover system quality, consistency covers information quality, satisfaction
covers user satisfaction, and efficiency covers net benefits.

                             Table 3.5 Stakeholder Feedback


 Stakeholder            Profile                   Why asked                Instruments


 Owner                  Owns         Renatha Confirms                the Feedback log, SUS,
                        Living and decides requirements              and acceptance items
                        on         inventory,     what the dashboard
                        occupancy          and must      show,       and
                        resident                  judges the benefit
                        engagement


 Caretaker              Runs              daily   Main       user,     so Feedback          log,
                        operations         and judges         workflow black-box           tests,
                        enters stock, and         fit,   effort      and SUS,         acceptance
                        resident data             adoption                 items


 Current residents      People living in the Stock availability            Resident
                        12 rooms                                           questionnaire


 Prospective            People     with     an    Depend on clear          Resident
 residents              entry in the down queue status                     questionnaire
                        payment queue
          BAB IV​         SOLUTION DEVELOPMENT RESULT

IV.1​ Requirement Analysis

This is the requirements analysis section, in which each requirement is given an identifier
and a priority using the MoSCoW method: Must requirements are needed for the system
to solve the stated problems, Should requirements add important value but can follow
later in an increment, and Could requirements are included when time allows. Table IV.1
lists the functional requirements of the system.

                         Table IV.1 Requirement Analysis Table


     ID                             Requirement                              Priority


             The system should let the owner and caretaker log in
FR01                                                                           Must
             and log out, and show each role only its own menus


             The caretaker can add, edit and delete stock items
FR02                                                                           Must
             (name, unit, current quantity, minimum stock)


             The caretaker can record stock in, and the system
FR03                                                                           Must
             adds the amount to the current quantity


             The caretaker can record stock out, and the system
FR04         subtracts the amount. The system rejects an amount                Must
             larger than the current stock


             The system shall keep a history of every stock in and
FR05                                                                          Should
             stock out (date, quantity, who recorded it)
          When an item's quantity is at or below its minimum,
FR06      the system shall show a low-stock notification to the   Must
          owner and caretaker


          The caretaker can add and edit rooms (room number,
FR07                                                              Must
          monthly price, status vacant or occupied)


          The caretaker can add and edit resident data with a
          status of prospective, active or former. The system
FR08                                                              Must
          requires mandatory fields and rejects duplicate
          residents




IV.1.1​ BPMN stock As is
IV.1.2​ BPMN stock to be




IV.1.3​ BPMN resident waiting list as is




IV.1.4​ BPMN resident waiting list to be
IV.1.5​ Use case diagram




IV.2​ System Design

Following the Iterative and Incremental method in Section III.3.1, the functional
requirements in Table IV.1 are divided into three increments. The increments are ordered
by value to the owner and by dependency between modules. The first increment covers
login and the core stock functions, because they answer the first research question directly
and do not depend on other modules. The second increment adds stock history and the
low-stock notification, which build on the stock records from the first increment. The
third increment covers room and resident data. Table IV.4 shows the planned scope of
each increment.

                         Table IV.2 Planned Scope Table

 Increment          Planned Scope                                         Requirement

 1                  User login and role-based menus, stock item           FR01, FR02,
                    management, and recording of stock in and stock out   FR03, FR04

 2                  Stock movement history and low-stock notification     FR05, FR06
                    for the owner and the caretaker

 3                  Room management and resident data with                FR07, FR08
                    prospective, active and former status
In each increment, the team designs or updates the entity-relationship model and the
UML activity and class diagrams for the module before implementation. The main
entities are user, stock item, stock movement, room and resident. A stock item has many
stock movements, each stock movement is recorded by one user, and a room holds one
active resident.



IV.3​ System Prototype Development

The prototype is built with Laravel using the MVC pattern described in Section II.2.2,
with a MySQL database and Blade templates for the interface. The table below shows the
planned build, the tools and the status of each increment. The status is updated at the end
of each sprint review.

                           Table IV.3 Prototype System Development Table

 Increment         Planned Build                       Tools                    Status
                   Login and role middleware, stock    Laravel, Blade,
1                  item CRUD, stock in and stock out   Tailwind CSS, MySQL     ?
                   forms with validation
                   Stock history table, low-stock      Laravel, Blade,
2                  check and notification badge on     Tailwind CSS, MySQL     ?
                   the dashboard
                   Room CRUD, resident CRUD            Laravel, Blade,
3                  with status, duplicate and          Tailwind CSS, MySQL     ?
                   required-field validation




IV.4​ Prototype Functionality Testing

The prototype is tested with black-box testing, as described in Section III.3.3. Test cases
are prepared from the functional requirements and cover both valid input and input that
the system should reject. For each case, the team records the expected result, the actual
result and the status (pass or fail). Failed cases are corrected and retested before the sprint
review. Table IV.6 lists the test cases.

                           Table IV.4 Prototype Testing Table


                                                       Expected      Actual
    ID         Test case          Requirement                                      Status
                                                        result       result
       Log in as the          FR01         Login succeeds
       caretaker with a                    and only the
TC01   valid username and                  caretaker menus
       password                            are shown
       Log in with a          FR01         Login is rejected
       wrong password                      and an error
TC02                                       message is
                                           shown
       Add a stock item       FR02         Item is saved
TC03   with all fields                     and shown in
       filled                              the stock list
       Add a stock item       FR02         Item is not
       with the minimum                    saved and a
TC04   stock field empty                   required-field
                                           message is
                                           shown
       Record stock in of     FR03, FR05   Quantity
       10 units for an                     becomes 15 and
TC05   item with 5 units                   the entry
                                           appears in the
                                           stock history
       Record stock out       FR04         Transaction is
       of 8 units for an                   rejected with a
TC06   item with 5 units                   message that the
                                           amount exceeds
                                           current stock
       Record stock out       FR06         Low-stock
       so that the quantity                notification
TC07   reaches the                         appears for the
       minimum stock                       owner and the
                                           caretaker
       Add a room with a      FR07         Room is saved
       room number,                        and shown in
TC08   monthly price and                   the room list as
       status vacant                       vacant
       Add a resident         FR08         Resident is
       with all mandatory                  saved and
TC09   fields and status                   shown with
       prospective                         status
                                           prospective
       Add a resident         FR08         Data is not
       with the same                       saved and a
TC10   name and phone                      duplicate
       number as an                        warning is
       existing resident                   shown

​
                       APPENDIX

A.​ EVIDENCE OF COMMUNICATION WITH PROBLEM OWNER
B.​ DOCUMENTATION OF COMMUNICATION WITH PROBLEM OWNER




C.​ DATA COLLECTION INSTRUMENTS
D.​ ADVISORY LOGBOOK



              Tanggal             Tanggal
No                                                 Catatan Bimbingan                        Status           Keterangan
                  Input       Bimbingan



    1        10/8/2026            9/28/2026        1. solusi peminatan,

                                                   2. solusi yang dipilih,

                                                      3. proses bisnis,

                                                rti keluhan, pembayaran

                                                usi dari masalah yang d

                                               mpang ga usah bagus ya



    2        10/8/2026            10/8/2026                 - Revisi PPT

                                                      - Revisi Proposal




E.​ AI USE DECLARATION



Table 1. AI Device Specifications


                   Nama                                                                              Tertanam di Aplikasi Lain?
    No                                 Versi       Pengembang            Jenis Penggunaan
          Perangkat/Aplikasi AI                                                                             (Sebutkan)




1        Claude                   Sonnet 5      Anthropic          Assisted with checking        Tidak
Table 2. AI Usage History


          Nama                       Tanggal                                                                URL History
No                      Versi                              Deskripsi Singkat Penggunaan
      Perangkat AI                 Penggunaan                                                                    Chat




1    Claude          Sonnet 5.5   11/10/2026    Helped review and correct the flowchart that was https://claude.ai/share/
                                                created.                                                 9679356c-fb32-4acf-8
                                                                                                         9c8-a86ba1afdd73




2    Claude          Sonnet 5.5   11/10/2026    Helped review and correct the fishbone diagram that was https://claude.ai/share/
                                                created.                                                 9679356c-fb32-4acf-8
                                                                                                         9c8-a86ba1afdd73




F.​ MEMBER TASK DISTRIBUTION AND CONTRIBUTION

Attach member data and tasks performed during the capstone project



    Student Id                                 Name                                                 Contribution



    102022340217                               Ahmad Dwi Juliyansyah                                Chapter 1:
                                          ●​ 1.2 Root Cause
                                              Analysis

                                          ●​ 1.5 Development
                                              Objectives

                                       Chapter 2:

                                          ●​ 2.2 Theory /
                                              General Concepts /
                                              Models / Related
                                              Standard
                                              Frameworks

                                       Chapter 3:

                                          ●​ 3.3.2 Data
                                              Collection
                                              Mechanism

                                          ●​ 3.4 Development
                                              Timeline



102022340338   Fata Aghna Putiaratqa   Chapter 1:

                                          ●​ 1.4 Proposed
                                              Solution

                                          ●​ 1.5 Development
                                              Objectives

                                          ●​ Development
                                              Benefits

                                       Chapter 2:

                                          ●​ 2.2 Theory /
                                            General Concepts /
                                            Models / Related
                                            Standard
                                            Frameworks

                                        ●​ 2.3 Comparison of
                                            Development
                                            Methods

                                     Chapter 3:

                                        ●​ 3.1 Regulations
                                            and Scientific
                                            Standards of
                                            Information
                                            Systems

                                        ●​ 3.2 Regulation
                                            Constraints

                                        ●​ 3.4 Development
                                            Timeline



102022340306   Gusti Muhammad        Chapter 1:
               Malvin Athallahsyah
                                        ●​ 1.2 Root Cause
                                            Analysis

                                        ●​ 1.4 Proposed
                                            Solution

                                        ●​ 1.3 Problem
                                            Formulation

                                     Chapter 2:
   ●​ 2.2 Theory /
       General Concepts /
       Models / Related
       Standard
       Frameworks

Chapter 3:

   ●​ 3.1 Systematic of
       Development

   ●​ 3.2 Data
       Collection
       Mechanism

   ●​ 3.3 Development
       Timeline
```
